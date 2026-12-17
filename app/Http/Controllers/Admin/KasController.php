<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTransactionRequest;
use App\Models\Transaction;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KasController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => (string) $request->query('jenis', ''),
            'label' => (string) $request->query('label', ''),
            'from' => (string) $request->query('from', ''),
            'to' => (string) $request->query('to', ''),
        ];

        $query = Transaction::query()->orderByDesc('tanggal')->orderByDesc('id');
        $all = $query->get();

        $labels = $all
            ->map(fn (Transaction $t) => ($t->jenis instanceof TransactionType ? $t->jenis : TransactionType::from((string) $t->jenis)) === TransactionType::Income ? $t->sumber : $t->kategori)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $cash = $this->service->cashSummary($all);

        $filtered = $all->filter(function (Transaction $t) use ($filters) {
            $jenisValue = $t->jenis instanceof TransactionType ? $t->jenis->value : (string) $t->jenis;

            if ($filters['jenis'] !== '' && $jenisValue !== $filters['jenis']) {
                return false;
            }

            $txLabel = $jenisValue === TransactionType::Income->value ? $t->sumber : $t->kategori;
            if ($filters['label'] !== '' && $txLabel !== $filters['label']) {
                return false;
            }

            $date = $t->tanggal->format('Y-m-d');
            if ($filters['from'] !== '' && $date < $filters['from']) {
                return false;
            }
            if ($filters['to'] !== '' && $date > $filters['to']) {
                return false;
            }

            if ($filters['q'] !== '') {
                $needle = mb_strtolower($filters['q']);
                $haystack = mb_strtolower(($t->keterangan ?? '').' '.($txLabel ?? ''));
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        $filteredSummary = $this->service->cashSummary($filtered);

        return view('admin.kas', [
            'filters' => $filters,
            'labels' => $labels,
            'cash' => $cash,
            'transactions' => $filtered,
            'filteredSummary' => $filteredSummary,
            'incomeSources' => KonveksiService::INCOME_SOURCES,
            'expenseCategories' => KonveksiService::EXPENSE_CATEGORIES,
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $jenis = $data['jenis'];
        $modalId = $jenis === TransactionType::Income->value ? 'modal-add-in' : 'modal-add-out';

        $tx = new Transaction([
            'code' => $this->service->nextCode('t'),
            'tanggal' => $data['tanggal'],
            'jenis' => $jenis,
            'keterangan' => trim((string) ($data['keterangan'] ?? '')),
            'nominal' => $data['nominal'],
        ]);

        $label = trim($data['label']);
        if ($jenis === TransactionType::Income->value) {
            $tx->sumber = $label;
        } else {
            $tx->kategori = $label;
        }
        $tx->save();

        $prefix = $jenis === TransactionType::Income->value ? 'Pemasukan' : 'Pengeluaran';
        $this->service->logActivity(
            $prefix.' '.$label.' Rp'.number_format((float) $data['nominal'], 0, ',', '.').' dicatat.'
        );

        return redirect()
            ->route('admin.kas')
            ->with('toast', $jenis === TransactionType::Income->value
                ? 'Pemasukan berhasil dicatat.'
                : 'Pengeluaran berhasil dicatat.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return back()->with('toast', 'Transaksi dihapus.');
    }
}

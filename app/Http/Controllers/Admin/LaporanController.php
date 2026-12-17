<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\KonveksiService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $month = (string) $request->query('month', now()->format('Y-m'));
        $periods = $this->service->periods();
        if (! in_array($month, $periods, true)) {
            $month = $periods[0] ?? now()->format('Y-m');
        }

        $txs = $this->service->filterMonth(Transaction::query(), 'tanggal', $month)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $cash = $this->service->cashSummary($txs);
        $payroll = $this->service->payrollRows($month);

        $byCategory = collect(KonveksiService::EXPENSE_CATEGORIES)
            ->map(fn (string $name) => [
                'name' => $name,
                'total' => (float) $txs->where('jenis', TransactionType::Expense)->where('kategori', $name)->sum('nominal'),
            ])
            ->filter(fn (array $cat) => $cat['total'] > 0)
            ->values();

        $businessName = $this->service->settings()['businessName'];

        return view('admin.laporan', compact(
            'month',
            'periods',
            'cash',
            'payroll',
            'byCategory',
            'businessName',
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $month = (string) $request->query('month', now()->format('Y-m'));
        $txs = $this->service->filterMonth(Transaction::query(), 'tanggal', $month)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $filename = 'konveksifin-kas-'.$month.'.csv';

        return response()->streamDownload(function () use ($txs) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Jenis', 'Keterangan', 'Kategori/Sumber', 'Nominal']);
            foreach ($txs as $t) {
                $isIncome = $t->jenis === TransactionType::Income;
                fputcsv($handle, [
                    $t->tanggal->format('Y-m-d'),
                    $isIncome ? 'Pemasukan' : 'Pengeluaran',
                    $t->keterangan,
                    $isIncome ? $t->sumber : $t->kategori,
                    (float) $t->nominal,
                ]);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

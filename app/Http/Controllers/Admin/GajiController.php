<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaySalaryRequest;
use App\Models\SalaryPayment;
use App\Models\Transaction;
use App\Models\User;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GajiController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $period = (string) $request->query('period', now()->format('Y-m'));
        $periods = $this->service->periods();
        if (! in_array($period, $periods, true)) {
            $period = $periods[0] ?? now()->format('Y-m');
        }

        $rows = $this->service->payrollRows($period);
        $total = (float) $rows->sum('total');
        $unpaid = (float) $rows->where('paid', false)->sum('total');

        return view('admin.gaji', [
            'period' => $period,
            'periods' => $periods,
            'rows' => $rows,
            'total' => $total,
            'paidTotal' => $total - $unpaid,
            'unpaidTotal' => $unpaid,
        ]);
    }

    public function pay(PaySalaryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = User::query()->findOrFail($data['user_id']);
        $row = $this->service->buildPayroll($user, $data['period']);

        if ($row['paid']) {
            return back()->with('toast', 'Gaji ini sudah dibayar.')->with('toast_tone', 'red');
        }

        if ($row['total'] <= 0) {
            return back()->with('toast', 'Belum ada produksi terverifikasi untuk dibayar.')->with('toast_tone', 'red');
        }

        DB::transaction(function () use ($user, $data, $row) {
            $today = now()->toDateString();

            SalaryPayment::query()->create([
                'code' => $this->service->nextCode('g'),
                'user_id' => $user->id,
                'period' => $data['period'],
                'amount' => $row['total'],
                'paid_at' => $today,
            ]);

            Transaction::query()->create([
                'code' => $this->service->nextCode('t'),
                'tanggal' => $today,
                'jenis' => TransactionType::Expense,
                'keterangan' => 'Gaji '.$user->name.' - '.$data['period'],
                'nominal' => $row['total'],
                'kategori' => 'Gaji',
            ]);

            $this->service->logActivity(
                'Gaji '.$user->name.' periode '.$data['period'].' dibayar Rp'.number_format($row['total'], 0, ',', '.').'.'
            );
        });

        return back()->with('toast', 'Gaji ditandai dibayar dan dicatat di Buku Kas.');
    }
}

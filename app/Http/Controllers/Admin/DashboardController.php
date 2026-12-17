<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Budget;
use App\Services\KonveksiService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(): View
    {
        $month = now()->format('Y-m');
        $cash = $this->service->cashSummary();
        $spendThisMonth = $this->service->cashSummaryForMonth($month)['keluar'];
        $counts = $this->service->productionCounts($month);
        $payroll = $this->service->payrollRows($month);
        $verifiedPcs = (int) $payroll->sum('terverifikasi');
        $payrollTotal = (float) $payroll->sum('total');

        $nearLimit = Budget::query()->orderBy('kategori')->get()
            ->map(fn (Budget $budget) => [
                'budget' => $budget,
                'status' => $this->service->budgetStatus($budget, $month),
            ])
            ->filter(fn (array $item) => $item['status']['level'] !== 'ok')
            ->sortByDesc(fn (array $item) => $item['status']['percent'])
            ->values();

        $activities = Activity::query()->orderByDesc('ts')->limit(6)->get();
        $series = $this->service->monthlySeries(6, $month);

        return view('admin.dashboard', compact(
            'month',
            'cash',
            'spendThisMonth',
            'counts',
            'verifiedPcs',
            'payrollTotal',
            'nearLimit',
            'activities',
            'series',
        ));
    }
}

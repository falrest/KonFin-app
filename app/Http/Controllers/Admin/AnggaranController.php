<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBudgetRequest;
use App\Http\Requests\Admin\UpdateBudgetRequest;
use App\Models\Budget;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnggaranController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $month = (string) $request->query('month', now()->format('Y-m'));
        $periods = $this->service->periods();
        if (! in_array($month, $periods, true)) {
            $month = $periods[0] ?? now()->format('Y-m');
        }

        $budgets = Budget::query()->orderBy('kategori')->get();
        $items = $budgets->map(fn (Budget $budget) => [
            'budget' => $budget,
            'status' => $this->service->budgetStatus($budget, $month),
        ]);

        $total = (float) $items->sum(fn (array $i) => (float) $i['budget']->nominal);
        $used = (float) $items->sum(fn (array $i) => $i['status']['used']);

        $taken = $budgets->pluck('kategori')->all();
        $availableForCreate = array_values(array_diff(KonveksiService::EXPENSE_CATEGORIES, $taken));

        return view('admin.anggaran', [
            'month' => $month,
            'periods' => $periods,
            'items' => $items,
            'total' => $total,
            'used' => $used,
            'availableForCreate' => $availableForCreate,
            'allCategories' => KonveksiService::EXPENSE_CATEGORIES,
            'takenCategories' => $taken,
        ]);
    }

    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (Budget::query()->where('kategori', $data['kategori'])->exists()) {
            return back()
                ->withInput()
                ->with('open_modal', 'modal-budget-create')
                ->withErrors(['kategori' => 'Anggaran untuk kategori ini sudah ada.'], 'modal');
        }

        Budget::query()->create([
            'code' => $this->service->nextCode('b'),
            'kategori' => $data['kategori'],
            'nominal' => $data['nominal'],
        ]);

        return back()->with('toast', 'Anggaran disimpan.');
    }

    public function update(UpdateBudgetRequest $request, Budget $budget): RedirectResponse
    {
        $data = $request->validated();

        $duplicate = Budget::query()
            ->where('kategori', $data['kategori'])
            ->where('id', '!=', $budget->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with('open_modal', 'modal-budget-edit-'.$budget->code)
                ->withErrors(['kategori' => 'Anggaran untuk kategori ini sudah ada.'], 'modal');
        }

        $budget->update([
            'kategori' => $data['kategori'],
            'nominal' => $data['nominal'],
        ]);

        return back()->with('toast', 'Anggaran disimpan.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        $budget->delete();

        return back()->with('toast', 'Anggaran dihapus.');
    }
}

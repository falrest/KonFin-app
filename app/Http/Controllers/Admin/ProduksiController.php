<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductionStatus;
use App\Http\Controllers\Controller;
use App\Models\Production;
use App\Models\User;
use App\Services\KonveksiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduksiController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $filters = [
            'month' => $request->has('month') ? (string) $request->query('month') : now()->format('Y-m'),
            'userId' => (string) $request->query('userId', ''),
            'produk' => (string) $request->query('produk', ''),
            'status' => (string) $request->query('status', ''),
        ];

        $query = Production::query()->with('user')->orderByDesc('tanggal')->orderByDesc('id');
        if ($filters['month'] !== '') {
            $this->service->filterMonth($query, 'tanggal', $filters['month']);
        }
        if ($filters['userId'] !== '') {
            $query->where('user_id', $filters['userId']);
        }
        if ($filters['produk'] !== '') {
            $query->where('produk', $filters['produk']);
        }
        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        $list = $query->get();
        $sent = $list->filter(fn (Production $p) => $p->status !== ProductionStatus::Draft);
        $verified = $list->filter(fn (Production $p) => $p->status === ProductionStatus::Verified);
        $pending = $list->filter(fn (Production $p) => $p->status === ProductionStatus::Pending);

        $stats = [
            'dicatat' => (int) $sent->sum('jumlah'),
            'terverifikasi' => (int) $verified->sum('fisik'),
            'menunggu' => (int) $pending->sum('jumlah'),
            'selisih' => (int) $verified->sum(fn (Production $p) => $p->jumlah - (int) $p->fisik),
        ];

        return view('admin.produksi', [
            'filters' => $filters,
            'list' => $list,
            'stats' => $stats,
            'employees' => User::query()->employees()->get(),
            'products' => KonveksiService::PRODUCTS,
            'periods' => $this->service->periods(),
        ]);
    }
}

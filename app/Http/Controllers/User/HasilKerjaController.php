<?php

namespace App\Http\Controllers\User;

use App\Enums\ProductionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreProductionRequest;
use App\Models\Production;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HasilKerjaController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function create(): View
    {
        return view('user.hasil-kerja', [
            'products' => KonveksiService::PRODUCTS,
        ]);
    }

    public function store(StoreProductionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();
        $send = ($data['action'] ?? 'send') === 'send';
        $status = $send ? ProductionStatus::Pending : ProductionStatus::Draft;

        $entry = Production::query()->create([
            'code' => $this->service->nextCode('p'),
            'user_id' => $user->id,
            'produk' => $data['produk'],
            'jumlah' => (int) $data['jumlah'],
            'tanggal' => now()->toDateString(),
            'catatan' => trim((string) ($data['catatan'] ?? '')),
            'status' => $status,
        ]);

        if ($send) {
            $firstName = Str::before($user->name, ' ');
            $this->service->logActivity(
                $firstName.' mengirim '.$entry->jumlah.' '.strtolower($entry->produk).'.'
            );
        }

        return redirect()->route('user.hasil-kerja.sukses', $entry);
    }

    public function success(Request $request, Production $production): View
    {
        abort_unless((int) $production->user_id === (int) $request->user()->id, 403);

        return view('user.hasil-kerja-sukses', [
            'entry' => $production,
        ]);
    }
}

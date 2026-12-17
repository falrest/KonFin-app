<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectProductionRequest;
use App\Http\Requests\Admin\VerifyProductionRequest;
use App\Models\Production;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(): View
    {
        $list = Production::query()
            ->with('user')
            ->pending()
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $rates = $this->service->settings()['rates'];

        return view('admin.verifikasi', compact('list', 'rates'));
    }

    public function verify(VerifyProductionRequest $request, Production $production): RedirectResponse
    {
        if ($production->status !== ProductionStatus::Pending) {
            return back()->with('toast', 'Data ini sudah diproses.')->with('toast_tone', 'orange');
        }

        $fisik = (int) $request->validated('fisik');

        $production->update([
            'status' => ProductionStatus::Verified,
            'fisik' => $fisik,
            'verified_at' => now(),
        ]);

        $owner = Str::before($production->user->name, ' ');
        $this->service->logActivity(
            'Admin memverifikasi '.$fisik.' '.strtolower($production->produk).' milik '.$owner.'.'
        );

        return back()->with('toast', 'Hasil kerja berhasil diverifikasi.');
    }

    public function reject(RejectProductionRequest $request, Production $production): RedirectResponse
    {
        if ($production->status !== ProductionStatus::Pending) {
            return back()->with('toast', 'Data ini sudah diproses.')->with('toast_tone', 'orange');
        }

        $alasan = $request->validated('alasan');

        $production->update([
            'status' => ProductionStatus::Rejected,
            'fisik' => 0,
            'alasan' => $alasan,
            'verified_at' => now(),
        ]);

        $owner = Str::before($production->user->name, ' ');
        $this->service->logActivity(
            'Admin menolak '.$production->jumlah.' '.strtolower($production->produk).' milik '.$owner.'.'
        );

        return back()->with('toast', 'Hasil kerja ditolak.')->with('toast_tone', 'orange');
    }
}

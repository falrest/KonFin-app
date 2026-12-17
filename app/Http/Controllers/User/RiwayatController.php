<?php

namespace App\Http\Controllers\User;

use App\Enums\ProductionStatus;
use App\Http\Controllers\Controller;
use App\Models\Production;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = (string) $request->query('status', '');

        $query = Production::query()
            ->forUser($user->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($filter !== '') {
            $query->where('status', $filter);
        }

        $list = $query->get();
        $myWage = $this->service->buildPayroll($user, now()->format('Y-m'));

        $filters = [
            '' => 'Semua',
            ProductionStatus::Draft->value => 'Belum dikirim',
            ProductionStatus::Pending->value => 'Menunggu',
            ProductionStatus::Verified->value => 'Terverifikasi',
            ProductionStatus::Rejected->value => 'Ditolak',
        ];

        return view('user.riwayat', compact('list', 'myWage', 'filter', 'filters'));
    }

    public function send(Request $request, Production $production): RedirectResponse
    {
        $user = $request->user();
        abort_unless((int) $production->user_id === (int) $user->id, 403);

        if ($production->status !== ProductionStatus::Draft) {
            return back()->with('toast', 'Catatan ini sudah dikirim sebelumnya.')->with('toast_tone', 'orange');
        }

        $production->update(['status' => ProductionStatus::Pending]);
        $firstName = Str::before($user->name, ' ');
        $this->service->logActivity(
            $firstName.' mengirim '.$production->jumlah.' '.strtolower($production->produk).'.'
        );

        return back()->with('toast', 'Hasil kerja berhasil dikirim.');
    }

    public function destroy(Request $request, Production $production): RedirectResponse
    {
        $user = $request->user();
        abort_unless((int) $production->user_id === (int) $user->id, 403);

        if ($production->status !== ProductionStatus::Draft) {
            return back()->with('toast', 'Hanya catatan yang belum dikirim yang bisa dihapus.')->with('toast_tone', 'red');
        }

        $production->delete();

        return back()->with('toast', 'Catatan dihapus.');
    }
}

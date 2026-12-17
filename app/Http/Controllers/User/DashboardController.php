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

class DashboardController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $today = now()->toDateString();
        $month = now()->format('Y-m');

        $mine = Production::query()->forUser($user->id)->get();

        $todayList = $mine->filter(
            fn (Production $p) => $p->tanggal->format('Y-m-d') === $today
                && $p->status !== ProductionStatus::Rejected
        );

        $topiToday = (int) $todayList->where('produk', 'Topi')->sum('jumlah');
        $dasiToday = (int) $todayList->where('produk', 'Dasi')->sum('jumlah');

        $drafts = $mine->filter(fn (Production $p) => $p->status === ProductionStatus::Draft)->count();
        $pending = $mine->filter(fn (Production $p) => $p->status === ProductionStatus::Pending)->count();
        $verifiedMonth = $mine->filter(
            fn (Production $p) => $p->status === ProductionStatus::Verified
                && $p->tanggal->format('Y-m') === $month
        )->sum('fisik');
        $rejectedMonth = $mine->filter(
            fn (Production $p) => $p->status === ProductionStatus::Rejected
                && $p->tanggal->format('Y-m') === $month
        )->count();

        $myWage = $this->service->buildPayroll($user, $month);

        return view('user.dashboard', [
            'user' => $user,
            'today' => $today,
            'topiToday' => $topiToday,
            'dasiToday' => $dasiToday,
            'drafts' => (int) $drafts,
            'pending' => (int) $pending,
            'verifiedMonth' => (int) $verifiedMonth,
            'rejectedMonth' => (int) $rejectedMonth,
            'myWage' => $myWage,
        ]);
    }

    public function sendDrafts(Request $request): RedirectResponse
    {
        $user = $request->user();
        $drafts = Production::query()
            ->forUser($user->id)
            ->where('status', ProductionStatus::Draft)
            ->get();

        $firstName = Str::before($user->name, ' ');
        foreach ($drafts as $entry) {
            $entry->update(['status' => ProductionStatus::Pending]);
            $this->service->logActivity(
                $firstName.' mengirim '.$entry->jumlah.' '.strtolower($entry->produk).'.'
            );
        }

        return back()->with('toast', $drafts->count().' catatan berhasil dikirim.');
    }
}

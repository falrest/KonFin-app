<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdatePasswordRequest;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $row = $this->service->buildPayroll($user, now()->format('Y-m'));

        return view('user.profil', compact('user', 'row'));
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (! Hash::check($data['old_password'], $user->password)) {
            return back()
                ->with('open_modal', 'modal-password')
                ->withErrors(['old_password' => 'Kata sandi lama tidak sesuai.'], 'modal');
        }

        $user->update(['password' => $data['new_password']]);

        return back()->with('toast', 'Kata sandi berhasil diubah.');
    }
}

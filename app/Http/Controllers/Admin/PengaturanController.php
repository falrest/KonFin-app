<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Setting;
use App\Models\User;
use App\Services\KonveksiService;
use Database\Seeders\KonveksiSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(): View
    {
        return view('admin.pengaturan', [
            'settings' => $this->service->settings(),
            'products' => KonveksiService::PRODUCTS,
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Setting::setValue('businessName', trim($data['businessName']));
        Setting::setValue('rates', [
            'Topi' => (float) $data['rates']['Topi'],
            'Dasi' => (float) $data['rates']['Dasi'],
        ]);

        return back()->with('toast', 'Pengaturan disimpan.');
    }

    public function reset(Request $request): RedirectResponse
    {
        (new KonveksiSeeder)->run();

        $admin = User::query()->where('role', 'admin')->first();
        if ($admin) {
            Auth::login($admin, true);
            $request->session()->regenerate();
        }

        return redirect()->route('admin.pengaturan')->with('toast', 'Data contoh dikembalikan.');
    }
}

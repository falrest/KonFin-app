<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Models\User;
use App\Services\KonveksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function __construct(private readonly KonveksiService $service) {}

    public function index(): View
    {
        $month = now()->format('Y-m');
        $rows = $this->service->payrollRows($month);

        return view('admin.karyawan', [
            'month' => $month,
            'rows' => $rows,
            'products' => KonveksiService::PRODUCTS,
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $employee = User::query()->create([
            'name' => trim($data['nama']),
            'username' => $data['username'],
            'email' => $data['username'].'@konveksifin.local',
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'produk' => $data['produk'],
        ]);

        $this->service->logActivity('Karyawan baru '.$employee->name.' ditambahkan.');

        return back()->with('toast', 'Karyawan baru ditambahkan.');
    }
}

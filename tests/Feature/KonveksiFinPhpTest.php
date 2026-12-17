<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Production;
use App\Models\SalaryPayment;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\KonveksiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KonveksiFinPhpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new KonveksiSeeder)->run();
    }

    public function test_landing_and_legacy_redirects(): void
    {
        $this->get('/')->assertOk()->assertSee('KonveksiFin')->assertSee('Masuk ke Sistem');
        $this->get('/login')->assertOk()->assertSee('MASUK');

        $this->get('/konveksifin')->assertRedirect('/');
        $this->get('/konveksifin/login.html')->assertRedirect('/login');
        $this->get('/konveksifin/admin/kas.html')->assertRedirect('/admin/kas');
        $this->get('/konveksifin/user/riwayat.html')->assertRedirect('/user/riwayat');
    }

    public function test_login_and_role_guards(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'wrong'])
            ->assertSessionHasErrors('auth');

        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertOk()->assertSee('Saldo Kas')->assertSee('Apakah Anda ingin logout?');
        $this->get('/user/dashboard')->assertRedirect('/admin/dashboard');

        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['username' => 'karyawan', 'password' => 'user123'])
            ->assertRedirect('/user/dashboard');

        $this->get('/user/dashboard')->assertOk()->assertSee('Hasil Kerja Hari Ini');
        $this->get('/user/profil')->assertOk()->assertSee('Apakah Anda ingin logout?');
        $this->get('/admin/dashboard')->assertRedirect('/user/dashboard');

        // Sudah login: /login mengarahkan ke dashboard role (tidak memaksa logout)
        $this->get('/login')->assertRedirect('/user/dashboard');
        $this->get('/user/dashboard')->assertOk();
    }

    public function test_all_admin_pages_and_crud_workflows(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        foreach ([
            '/admin/dashboard',
            '/admin/kas',
            '/admin/anggaran',
            '/admin/produksi',
            '/admin/verifikasi',
            '/admin/gaji',
            '/admin/karyawan',
            '/admin/laporan',
            '/admin/pengaturan',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Buku Kas: tambah & hapus
        $this->post('/admin/kas', [
            'tanggal' => now()->toDateString(),
            'jenis' => 'masuk',
            'keterangan' => 'Order seragam',
            'label' => 'Pesanan Pelanggan',
            'nominal' => 500000,
        ])->assertRedirect('/admin/kas');

        $tx = Transaction::where('keterangan', 'Order seragam')->firstOrFail();
        $this->delete('/admin/kas/'.$tx->code)->assertRedirect();
        $this->assertDatabaseMissing('transactions', ['id' => $tx->id]);

        // Anggaran: tambah, ubah, hapus
        $this->post('/admin/anggaran', [
            'kategori' => 'Lain-lain',
            'nominal' => 750000,
        ])->assertRedirect();

        $budget = Budget::where('kategori', 'Lain-lain')->firstOrFail();
        $this->put('/admin/anggaran/'.$budget->code, [
            'kategori' => 'Lain-lain',
            'nominal' => 900000,
        ])->assertRedirect();
        $this->assertEquals(900000.0, (float) $budget->fresh()->nominal);

        $this->delete('/admin/anggaran/'.$budget->code)->assertRedirect();
        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);

        // Verifikasi & Tolak produksi
        $pending = Production::where('status', 'menunggu')->get();
        $first = $pending->firstOrFail();
        $this->post('/admin/verifikasi/'.$first->code.'/verify', [
            'fisik' => $first->jumlah - 1,
        ])->assertRedirect();
        $this->assertEquals('terverifikasi', $first->fresh()->status->value);

        $second = $pending->skip(1)->firstOrFail();
        $this->post('/admin/verifikasi/'.$second->code.'/reject', [
            'alasan' => 'Jahitan rusak',
        ])->assertRedirect();
        $this->assertEquals('ditolak', $second->fresh()->status->value);

        // Bayar Gaji
        $budi = User::where('username', 'karyawan')->firstOrFail();
        $period = now()->format('Y-m');
        $this->post('/admin/gaji/pay', [
            'user_id' => $budi->id,
            'period' => $period,
        ])->assertRedirect();
        $this->assertDatabaseHas('salary_payments', ['user_id' => $budi->id, 'period' => $period]);

        // Tambah Karyawan
        $this->post('/admin/karyawan', [
            'nama' => 'Sari Dewi',
            'username' => 'sari',
            'password' => 'rahasia123',
            'produk' => 'Topi',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['username' => 'sari', 'role' => 'user']);

        // Ekspor CSV Laporan & Pengeluaran per Kategori (transaksi hari ini agar deterministik di tanggal berapa pun)
        $this->post('/admin/kas', [
            'tanggal' => now()->toDateString(),
            'jenis' => 'masuk',
            'keterangan' => 'Penjualan tunai hari ini',
            'label' => 'Pesanan Pelanggan',
            'nominal' => 250000,
        ])->assertRedirect('/admin/kas');

        $this->get('/admin/laporan?month='.$period)
            ->assertOk()
            ->assertSee('Gaji')
            ->assertSee('data-print', false);

        $csv = $this->get('/admin/laporan/csv?month='.$period);
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
        $csvContent = $csv->streamedContent();
        $this->assertStringContainsString('Pemasukan', $csvContent);
        $this->assertStringContainsString('Pengeluaran', $csvContent);
        $this->assertStringContainsString('Pesanan Pelanggan', $csvContent);

        // Pengaturan & Reset
        $this->put('/admin/pengaturan', [
            'businessName' => 'Konveksi Maju',
            'rates' => ['Topi' => 3000, 'Dasi' => 2000],
        ])->assertRedirect();
        $this->assertEquals('Konveksi Maju', Setting::getValue('businessName'));

        $this->post('/admin/pengaturan/reset')->assertRedirect('/admin/pengaturan');
        $this->assertEquals('KonveksiFin', Setting::getValue('businessName'));
        $this->assertEquals(0, SalaryPayment::count());
    }

    public function test_modal_validation_errors_reopen_modal_and_use_modal_bag(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->post('/admin/kas', ['jenis' => 'masuk', 'nominal' => 0])
            ->assertSessionHas('open_modal', 'modal-add-in')
            ->assertSessionHasErrors(['tanggal', 'label', 'nominal'], errorBag: 'modal');

        $this->post('/admin/kas', ['jenis' => 'keluar', 'nominal' => 0])
            ->assertSessionHas('open_modal', 'modal-add-out')
            ->assertSessionHasErrors(['tanggal', 'label', 'nominal'], errorBag: 'modal');

        $this->post('/admin/anggaran', ['kategori' => 'Lain-lain', 'nominal' => 0])
            ->assertSessionHas('open_modal', 'modal-budget-create')
            ->assertSessionHasErrors(['nominal'], errorBag: 'modal');

        $budget = Budget::firstOrFail();
        $this->put('/admin/anggaran/'.$budget->code, ['kategori' => $budget->kategori, 'nominal' => 0])
            ->assertSessionHas('open_modal', 'modal-budget-edit-'.$budget->code)
            ->assertSessionHasErrors(['nominal'], errorBag: 'modal');

        $pending = Production::where('status', 'menunggu')->firstOrFail();
        $this->post('/admin/verifikasi/'.$pending->code.'/reject', ['alasan' => ''])
            ->assertSessionHas('open_modal', 'modal-reject-'.$pending->code)
            ->assertSessionHasErrors(['alasan'], errorBag: 'modal');

        $this->post('/admin/karyawan', ['nama' => '', 'username' => 'admin', 'password' => '123'])
            ->assertSessionHas('open_modal', 'modal-add-employee')
            ->assertSessionHasErrors(['nama', 'username', 'password'], errorBag: 'modal');

        $budi = User::where('username', 'karyawan')->firstOrFail();
        $this->actingAs($budi);
        $this->post('/user/profil/password', ['old_password' => 'user123', 'new_password' => '123'])
            ->assertSessionHas('open_modal', 'modal-password')
            ->assertSessionHasErrors(['new_password'], errorBag: 'modal');
    }

    public function test_all_user_pages_and_workflows(): void
    {
        $budi = User::where('username', 'karyawan')->firstOrFail();
        $this->actingAs($budi);

        foreach ([
            '/user/dashboard',
            '/user/hasil-kerja',
            '/user/riwayat',
            '/user/profil',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Catat hasil kerja sebagai draft
        $res = $this->post('/user/hasil-kerja', [
            'produk' => 'Topi',
            'jumlah' => 25,
            'catatan' => 'Batch sore',
            'action' => 'draft',
        ]);
        $created = Production::where('catatan', 'Batch sore')->firstOrFail();
        $res->assertRedirect('/user/hasil-kerja/sukses/'.$created->code);
        $this->get('/user/hasil-kerja/sukses/'.$created->code)->assertOk()->assertSee('25 pcs Topi');

        // Kirim satu draft
        $this->post('/user/produksi/'.$created->code.'/send')->assertRedirect();
        $this->assertEquals('menunggu', $created->fresh()->status->value);

        // Hapus draft lain
        $draft = Production::where('user_id', $budi->id)->where('status', 'belum_dikirim')->firstOrFail();
        $this->delete('/user/produksi/'.$draft->code)->assertRedirect();
        $this->assertDatabaseMissing('productions', ['id' => $draft->id]);

        // Ubah kata sandi
        $this->post('/user/profil/password', [
            'old_password' => 'user123',
            'new_password' => 'baru1234',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('baru1234', $budi->fresh()->password));
    }
}

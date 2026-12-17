<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Budget;
use App\Models\Production;
use App\Models\SalaryPayment;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KonveksiSeeder extends Seeder
{
    private int $c = 0;

    private function code(string $p): string
    {
        $this->c++;

        return $p.$this->c;
    }

    public function run(): void
    {
        Activity::query()->delete();
        SalaryPayment::query()->delete();
        Production::query()->delete();
        Budget::query()->delete();
        Transaction::query()->delete();
        Setting::query()->delete();
        User::query()->delete();

        Setting::setValue('businessName', 'KonveksiFin');
        Setting::setValue('rates', ['Topi' => 2500, 'Dasi' => 1800]);

        User::create(['name' => 'Admin', 'email' => 'admin@konveksifin.local', 'username' => 'admin', 'password' => Hash::make(config('demo.admin_password')), 'role' => 'admin']);
        $empsData = [
            ['karyawan', 'Budi Santoso', 'Topi'],
            ['siti', 'Siti Aminah', 'Dasi'],
            ['joko', 'Joko Prasetyo', 'Topi'],
            ['rina', 'Rina Wulandari', 'Dasi'],
        ];
        $emps = [];
        foreach ($empsData as [$u,$n,$p]) {
            $emps[] = User::create(['name' => $n, 'email' => $u.'@konveksifin.local', 'username' => $u, 'password' => Hash::make(config('demo.user_password')), 'role' => 'user', 'produk' => $p]);
        }
        [$budi,$siti,$joko,$rina] = $emps;

        $today = now()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');

        foreach ([['Bahan Baku', 5000000], ['Listrik & Air', 1000000], ['Transportasi', 800000], ['Perawatan Mesin', 1500000], ['Gaji', 10000000]] as [$k,$n]) {
            Budget::create(['code' => $this->code('b'), 'kategori' => $k, 'nominal' => $n]);
        }

        $tx = function ($t, $j, $ket, $label, $nom) {
            $d = ['code' => $this->code('t'), 'tanggal' => $t, 'jenis' => $j, 'keterangan' => $ket, 'nominal' => $nom];
            if ($j === 'masuk') {
                $d['sumber'] = $label;
            } else {
                $d['kategori'] = $label;
            }
            Transaction::create($d);
        };
        $tx(now()->subDays(10)->format('Y-m-d'), 'masuk', 'Modal awal operasional', 'Modal Pemilik', 15000000);
        $tx(now()->subDays(8)->format('Y-m-d'), 'masuk', 'Pesanan topi batch 1', 'Pesanan Pelanggan', 4500000);
        $tx(now()->subDays(5)->format('Y-m-d'), 'masuk', 'Penjualan langsung toko', 'Penjualan Langsung', 1200000);
        $tx(now()->subDays(4)->format('Y-m-d'), 'keluar', 'Pembelian kain & benang', 'Bahan Baku', 1500000);
        $tx(now()->subDays(9)->format('Y-m-d'), 'keluar', 'Servis mesin jahit', 'Perawatan Mesin', 300000);

        $add = function (User $u, string $produk, int $jml, string $tgl, string $status, array $x = []) {
            Production::create(array_merge([
                'code' => $this->code('p'), 'user_id' => $u->id, 'produk' => $produk, 'jumlah' => $jml,
                'tanggal' => $tgl, 'catatan' => '', 'status' => $status, 'fisik' => null,
            ], $x));
        };
        $earlyDay = min(3, (int) now()->format('d'));
        $early = $thisMonth.'-'.str_pad((string) $earlyDay, 2, '0', STR_PAD_LEFT);
        foreach ([[$budi, 100], [$siti, 80], [$joko, 110], [$rina, 90]] as [$e,$j]) {
            $add($e, $e->produk, $j, $early, 'terverifikasi', ['fisik' => $j - 2, 'verified_at' => $early.' 15:00:00']);
        }
        $add($budi, 'Topi', 120, now()->subDay()->format('Y-m-d'), 'menunggu');
        $add($siti, 'Dasi', 80, now()->subDay()->format('Y-m-d'), 'menunggu');
        $add($joko, 'Topi', 100, now()->subDays(2)->format('Y-m-d'), 'terverifikasi', ['fisik' => 98, 'verified_at' => now()->subDays(2)->format('Y-m-d').' 14:30:00']);
        $add($rina, 'Dasi', 90, now()->subDays(3)->format('Y-m-d'), 'ditolak', ['fisik' => 0, 'alasan' => 'Barang tidak ditemukan saat diperiksa.', 'verified_at' => now()->subDays(3)->format('Y-m-d').' 13:10:00']);
        $add($budi, 'Topi', 50, $today, 'menunggu');
        $add($budi, 'Dasi', 30, $today, 'belum_dikirim');

        $logs = [
            [now()->subDays(9)->format('Y-m-d').' 10:00:00', 'Pengeluaran Perawatan Mesin Rp300.000 dicatat.'],
            [now()->subDays(4)->format('Y-m-d').' 09:00:00', 'Pengeluaran Bahan Baku Rp1.500.000 dicatat.'],
            [now()->subDays(3)->format('Y-m-d').' 13:10:00', 'Admin menolak 90 dasi milik Rina.'],
            [now()->subDays(2)->format('Y-m-d').' 14:30:00', 'Admin memverifikasi 98 topi milik Joko.'],
            [now()->subDays(1)->format('Y-m-d').' 15:00:00', 'Siti mengirim 80 dasi.'],
            [now()->subDays(1)->format('Y-m-d').' 16:20:00', 'Budi mengirim 120 topi.'],
            [$today.' 08:15:00', 'Rekap gaji '.now()->subMonth()->translatedFormat('F Y').' telah dibuat.'],
            [$today.' 09:10:00', 'Budi mengirim 50 topi.'],
        ];
        foreach ($logs as [$ts,$text]) {
            Activity::create(['code' => $this->code('a'), 'ts' => $ts, 'text' => $text]);
        }
    }
}

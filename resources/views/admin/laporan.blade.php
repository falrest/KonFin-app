@extends('layouts.admin', ['pageTitle' => 'Laporan'])

@section('content')
@php use App\Support\Fmt; @endphp
<div class="toolbar no-print">
  <form method="GET" action="{{ route('admin.laporan') }}">
    <label class="inline-field">
      <span>Bulan</span>
      <select name="month" data-auto-submit>
        @foreach ($periods as $key)
          <option value="{{ $key }}" @selected($key === $month)>{{ Fmt::monthLabel($key) }}</option>
        @endforeach
      </select>
    </label>
  </form>
  <a class="btn btn-secondary" href="{{ route('admin.laporan.csv', ['month' => $month]) }}"><x-icon name="download" />Unduh Kas (CSV)</a>
  <button class="btn btn-primary" type="button" data-print><x-icon name="print" />Cetak Laporan</button>
</div>

<h2 class="print-title">Laporan {{ Fmt::monthLabel($month) }} - {{ $businessName }}</h2>

<div class="grid grid-3">
  <x-stat-card label="Pemasukan" :value="Fmt::rupiah($cash['masuk'])" icon="trend" tone="green" />
  <x-stat-card label="Pengeluaran" :value="Fmt::rupiah($cash['keluar'])" icon="download" tone="orange" />
  <x-stat-card label="Selisih Bulan Ini" :value="Fmt::rupiah($cash['saldo'])" icon="wallet" tone="blue" />
</div>

<div class="grid grid-2 mt">
  <section class="card">
    <h3>Pengeluaran per Kategori</h3>
    @if ($byCategory->isNotEmpty())
      <div class="table-wrap">
        <table class="table table-stack">
          <thead>
            <tr><th>Kategori</th><th class="num">Total</th></tr>
          </thead>
          <tbody>
            @foreach ($byCategory as $c)
              <tr>
                <td data-label="Kategori">{{ $c['name'] }}</td>
                <td data-label="Total" class="num">{{ Fmt::rupiah($c['total']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <x-empty-state message="Tidak ada pengeluaran." />
    @endif
  </section>

  <section class="card">
    <h3>Produksi dan Gaji per Karyawan</h3>
    <div class="table-wrap">
      <table class="table table-stack">
        <thead>
          <tr>
            <th>Karyawan</th>
            <th class="num">Dicatat</th>
            <th class="num">Terverifikasi</th>
            <th class="num">Selisih</th>
            <th class="num">Gaji</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($payroll as $r)
            <tr>
              <td data-label="Karyawan">{{ $r['user']->name }}</td>
              <td data-label="Dicatat" class="num">{{ Fmt::pcs($r['dicatat']) }}</td>
              <td data-label="Terverifikasi" class="num">{{ Fmt::pcs($r['terverifikasi']) }}</td>
              <td data-label="Selisih" class="num">{{ Fmt::pcs(max(0, $r['dicatat'] - $r['menunggu'] - $r['terverifikasi'])) }}</td>
              <td data-label="Gaji" class="num">{{ Fmt::rupiah($r['total']) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <p class="muted mt">Selisih = jumlah dicatat yang tidak sesuai barang fisik.</p>
  </section>
</div>
@endsection

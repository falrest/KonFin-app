@extends('layouts.admin', ['pageTitle' => 'Dashboard'])

@section('content')
@php use App\Support\Fmt; @endphp
<section class="welcome">
  <h2>Selamat datang, {{ Fmt::firstName(auth()->user()->name) }}</h2>
  <p>Ringkasan usaha untuk {{ Fmt::monthLabel($month) }}.</p>
</section>

<div class="grid grid-4">
  <x-stat-card label="Saldo Kas" :value="Fmt::rupiah($cash['saldo'])" icon="wallet" tone="blue" />
  <x-stat-card label="Pengeluaran Bulan Ini" :value="Fmt::rupiah($spendThisMonth)" icon="trend" tone="orange" />
  <x-stat-card label="Produksi Terverifikasi" :value="Fmt::pcs($verifiedPcs)" icon="check" tone="green" />
  <x-stat-card label="Total Gaji Bulan Ini" :value="Fmt::rupiah($payrollTotal)" icon="money" tone="blue" />
</div>

<div class="grid grid-2 mt">
  <section class="card">
    <h3>Ringkasan Keuangan</h3>
    <p class="muted">Pemasukan dan pengeluaran 6 bulan terakhir.</p>
    <x-bar-chart :series="$series" />
  </section>

  <section class="card">
    <h3>Produksi</h3>
    <p class="muted">Jumlah barang (pcs).</p>
    <ul class="prod-summary">
      <li><span class="badge badge-orange"><x-icon name="clock" />Menunggu Verifikasi</span><strong>{{ Fmt::pcs($counts['menunggu']) }}</strong></li>
      <li><span class="badge badge-green"><x-icon name="check" />Terverifikasi</span><strong>{{ Fmt::pcs($counts['terverifikasi']) }}</strong></li>
      <li><span class="badge badge-red"><x-icon name="x" />Ditolak</span><strong>{{ Fmt::pcs($counts['ditolak']) }}</strong></li>
    </ul>
    <a class="btn btn-primary btn-block" href="{{ route('admin.verifikasi') }}">Periksa Hasil Kerja</a>
  </section>
</div>

<div class="grid grid-2 mt">
  <section class="card">
    <h3>Anggaran Mendekati Batas</h3>
    @if ($nearLimit->isNotEmpty())
      @foreach ($nearLimit as $item)
        <div class="budget-mini">
          <div class="row-between">
            <strong>{{ $item['budget']->kategori }}</strong>
            <x-budget-note :level="$item['status']['level']" />
          </div>
          <x-progress-bar :percent="$item['status']['percent']" :level="$item['status']['level']" />
          <p class="muted">{{ Fmt::rupiah($item['status']['used']) }} dari {{ Fmt::rupiah($item['budget']->nominal) }} ({{ $item['status']['percent'] }}%)</p>
        </div>
      @endforeach
    @else
      <x-empty-state message="Semua anggaran masih aman." />
    @endif
  </section>

  <section class="card">
    <h3>Aktivitas Terbaru</h3>
    @if ($activities->isNotEmpty())
      <ul class="timeline">
        @foreach ($activities as $act)
          <li><span>{{ $act->text }}</span><small>{{ Fmt::dateTime($act->ts) }}</small></li>
        @endforeach
      </ul>
    @else
      <x-empty-state message="Belum ada aktivitas." />
    @endif
  </section>
</div>
@endsection

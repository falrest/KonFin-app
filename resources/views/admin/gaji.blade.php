@extends('layouts.admin', ['pageTitle' => 'Rekap Gaji'])

@section('content')
@php use App\Support\Fmt; @endphp
<div class="toolbar">
  <form method="GET" action="{{ route('admin.gaji') }}">
    <label class="inline-field">
      <span>Periode</span>
      <select name="period" data-auto-submit>
        @foreach ($periods as $key)
          <option value="{{ $key }}" @selected($key === $period)>{{ Fmt::monthLabel($key) }}</option>
        @endforeach
      </select>
    </label>
  </form>
</div>

<div class="grid grid-3">
  <x-stat-card label="Total Gaji" :value="Fmt::rupiah($total)" icon="money" tone="blue" />
  <x-stat-card label="Sudah Dibayar" :value="Fmt::rupiah($paidTotal)" icon="check" tone="green" />
  <x-stat-card label="Belum Dibayar" :value="Fmt::rupiah($unpaidTotal)" icon="clock" tone="orange" />
</div>

<section class="card mt">
  <p class="notice"><x-icon name="shield" /><span>Gaji hanya dihitung dari hasil produksi yang <strong>sudah diverifikasi Admin</strong> (jumlah fisik).</span></p>

  <div class="table-wrap">
    <table class="table table-stack">
      <thead>
        <tr>
          <th>Karyawan</th>
          <th>Periode</th>
          <th class="num">Produksi Dicatat</th>
          <th class="num">Terverifikasi</th>
          <th class="num">Tarif / Unit</th>
          <th class="num">Total Gaji</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($rows as $row)
          <tr>
            <td data-label="Karyawan">
              <strong>{{ $row['user']->name }}</strong>
              @if ($row['menunggu'] > 0)
                <br><small class="text-orange">{{ Fmt::pcs($row['menunggu']) }} masih menunggu verifikasi</small>
              @endif
            </td>
            <td data-label="Periode">{{ Fmt::monthLabel($row['period']) }}</td>
            <td data-label="Produksi Dicatat" class="num">{{ Fmt::pcs($row['dicatat']) }}</td>
            <td data-label="Terverifikasi" class="num"><strong>{{ Fmt::pcs($row['terverifikasi']) }}</strong></td>
            <td data-label="Tarif / Unit" class="num">
              @if (count($row['lines']))
                @foreach ($row['lines'] as $l)
                  {{ $l['produk'] }} {{ Fmt::rupiah($l['tarif']) }}@if (!$loop->last)<br>@endif
                @endforeach
              @else
                -
              @endif
            </td>
            <td data-label="Total Gaji" class="num"><strong>{{ Fmt::rupiah($row['total']) }}</strong></td>
            <td data-label="Status">
              @if ($row['paid'])
                <span class="badge badge-green"><x-icon name="check" />Dibayar</span>
              @else
                <span class="badge badge-orange">Belum Dibayar</span>
              @endif
            </td>
            <td data-label="" class="actions">
              <div class="btn-row">
                <button class="btn btn-secondary btn-sm" type="button" data-modal-open="modal-detail-{{ $row['user']->id }}">Rincian</button>
                @if (!$row['paid'])
                  <button class="btn btn-primary btn-sm" type="button" data-modal-open="modal-pay-{{ $row['user']->id }}" @disabled($row['total'] <= 0)>BAYAR</button>
                @endif
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

{{-- Modal Rincian & Konfirmasi Bayar --}}
@foreach ($rows as $row)
  <div class="modal-overlay" id="modal-detail-{{ $row['user']->id }}" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Rincian Gaji - {{ $row['user']->name }}">
      <h2 class="modal-title">Rincian Gaji - {{ $row['user']->name }}</h2>
      <div class="modal-body">
        <p class="muted">{{ Fmt::monthLabel($period) }}</p>
        <table class="table">
          <thead>
            <tr>
              <th>Produk</th>
              <th class="num">Fisik</th>
              <th class="num">Tarif</th>
              <th class="num">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($row['lines'] as $l)
              <tr>
                <td>{{ $l['produk'] }}</td>
                <td class="num">{{ Fmt::pcs($l['jumlah']) }}</td>
                <td class="num">{{ Fmt::rupiah($l['tarif']) }}</td>
                <td class="num">{{ Fmt::rupiah($l['subtotal']) }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="muted">Belum ada produksi terverifikasi.</td></tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3">Total Gaji</th>
              <th class="num">{{ Fmt::rupiah($row['total']) }}</th>
            </tr>
          </tfoot>
        </table>
        <p class="muted mt">
          Dicatat karyawan: {{ Fmt::pcs($row['dicatat']) }}. Terverifikasi: {{ Fmt::pcs($row['terverifikasi']) }}.
          @if ($row['paid'])
            Dibayar {{ Fmt::date($row['paidAt']) }}.
          @endif
        </p>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-primary" data-modal-close>TUTUP</button>
      </div>
    </div>
  </div>

  @if (!$row['paid'] && $row['total'] > 0)
    <div class="modal-overlay" id="modal-pay-{{ $row['user']->id }}" hidden>
      <div class="modal" role="dialog" aria-modal="true" aria-label="Bayar gaji?">
        <h2 class="modal-title">Bayar gaji?</h2>
        <div class="modal-body">
          <p class="modal-text">
            Gaji <strong>{{ $row['user']->name }}</strong> periode {{ Fmt::monthLabel($period) }} sebesar
            <strong>{{ Fmt::rupiah($row['total']) }}</strong>. Pembayaran akan otomatis tercatat sebagai pengeluaran di Buku Kas.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.gaji.pay') }}">
          @csrf
          <input type="hidden" name="user_id" value="{{ $row['user']->id }}">
          <input type="hidden" name="period" value="{{ $period }}">
          <div class="modal-actions">
            <button type="submit" class="btn btn-success">YA, TANDAI DIBAYAR</button>
            <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
          </div>
        </form>
      </div>
    </div>
  @endif
@endforeach
@endsection

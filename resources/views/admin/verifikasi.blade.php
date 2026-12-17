@extends('layouts.admin', ['pageTitle' => 'Verifikasi Hasil Kerja'])

@section('content')
@php use App\Support\Fmt; @endphp
<section class="card">
  <h3>Menunggu Verifikasi ({{ $list->count() }})</h3>
  <p class="muted">Periksa barang secara fisik, lalu isi jumlah yang benar-benar diterima. Hanya angka fisik yang dipakai untuk gaji.</p>

  @if ($list->isNotEmpty())
    <div class="table-wrap">
      <table class="table table-stack">
        <thead>
          <tr>
            <th>Karyawan</th>
            <th>Produk</th>
            <th>Tanggal</th>
            <th class="num">Dicatat</th>
            <th class="num">Fisik</th>
            <th class="num">Selisih</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($list as $p)
            @php $rate = (int) ($rates[$p->produk] ?? 0); @endphp
            <tr data-verify-row="{{ $p->code }}" data-jumlah="{{ $p->jumlah }}" data-rate="{{ $rate }}" data-owner="{{ $p->user->name }}" data-produk="{{ $p->produk }}">
              <td data-label="Karyawan">{{ $p->user->name }}</td>
              <td data-label="Produk">
                <span class="with-icon">
                  <x-icon :name="$p->produk === 'Topi' ? 'hat' : 'tie'" />
                  {{ $p->produk }}
                </span>
              </td>
              <td data-label="Tanggal">{{ Fmt::date($p->tanggal) }}</td>
              <td data-label="Dicatat" class="num">{{ Fmt::pcs($p->jumlah) }}</td>
              <td data-label="Fisik" class="num">
                <input class="inline-input" type="number" min="0" max="{{ $p->jumlah }}" step="1" inputmode="numeric" data-physical="{{ $p->code }}" aria-label="Jumlah fisik" placeholder="isi">
              </td>
              <td data-label="Selisih" class="num"><span data-gap="{{ $p->code }}">-</span></td>
              <td data-label="" class="actions">
                <div class="btn-row">
                  <button class="btn btn-success btn-sm" type="button" data-verify-trigger="{{ $p->code }}">VERIFIKASI</button>
                  <button class="btn btn-danger-outline btn-sm" type="button" data-modal-open="modal-reject-{{ $p->code }}">TOLAK</button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state message="Semua hasil kerja sudah diperiksa. Tidak ada yang menunggu." />
  @endif
</section>

{{-- Modal Konfirmasi Verifikasi --}}
@foreach ($list as $p)
  <div class="modal-overlay" id="modal-verify-{{ $p->code }}" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Verifikasi hasil kerja?">
      <h2 class="modal-title">Verifikasi hasil kerja?</h2>
      <div class="modal-body">
        <dl class="summary">
          <div><dt>Karyawan</dt><dd>{{ $p->user->name }}</dd></div>
          <div><dt>Produk</dt><dd>{{ $p->produk }}</dd></div>
          <div><dt>Jumlah dicatat</dt><dd>{{ Fmt::pcs($p->jumlah) }}</dd></div>
          <div><dt>Jumlah fisik</dt><dd><strong data-summary-fisik="{{ $p->code }}">0 pcs</strong></dd></div>
          <div><dt>Selisih</dt><dd data-summary-gap="{{ $p->code }}">0 pcs</dd></div>
          <div><dt>Upah yang dihitung</dt><dd><strong data-summary-wage="{{ $p->code }}">Rp0</strong></dd></div>
        </dl>
      </div>
      <form method="POST" action="{{ route('admin.verifikasi.verify', $p->code) }}">
        @csrf
        <input type="hidden" name="fisik" data-submit-fisik="{{ $p->code }}" value="">
        <div class="modal-actions">
          <button type="submit" class="btn btn-success">YA, VERIFIKASI</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Modal Tolak --}}
  <div class="modal-overlay" id="modal-reject-{{ $p->code }}" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Tolak hasil kerja?">
      <h2 class="modal-title">Tolak hasil kerja?</h2>
      <form class="form" method="POST" action="{{ route('admin.verifikasi.reject', $p->code) }}" novalidate>
        @csrf
        <p class="modal-text">{{ Fmt::pcs($p->jumlah) }} {{ $p->produk }} dari <strong>{{ $p->user->name }}</strong> akan ditolak dan tidak dihitung untuk gaji.</p>
        <label class="field">
          <span class="field-label">Alasan penolakan</span>
          <textarea name="alasan" rows="3" placeholder="Contoh: Barang tidak ditemukan">{{ session('open_modal') === 'modal-reject-' . $p->code ? old('alasan') : '' }}</textarea>
        </label>
        @if (session('open_modal') === 'modal-reject-' . $p->code && $errors->modal->any())
          <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
        @endif
        <div class="modal-actions">
          <button type="submit" class="btn btn-danger">YA, TOLAK</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>
@endforeach
@endsection

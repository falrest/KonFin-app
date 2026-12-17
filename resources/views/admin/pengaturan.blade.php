@extends('layouts.admin', ['pageTitle' => 'Pengaturan'])

@section('content')
<section class="card narrow">
  <h3>Usaha dan Tarif</h3>
  <form class="form" method="POST" action="{{ route('admin.pengaturan.update') }}" novalidate>
    @csrf
    @method('PUT')
    <label class="field">
      <span class="field-label">Nama usaha</span>
      <input name="businessName" value="{{ old('businessName', $settings['businessName']) }}">
    </label>
    @foreach ($products as $prod)
      <label class="field">
        <span class="field-label">Tarif per unit - {{ $prod }} (Rp)</span>
        <input type="number" min="1" step="1" inputmode="numeric" name="rates[{{ $prod }}]" value="{{ old('rates.' . $prod, $settings['rates'][$prod] ?? 0) }}">
      </label>
    @endforeach
    @if ($errors->any())
      <p class="form-error" role="alert">{{ $errors->first() }}</p>
    @endif
    <button class="btn btn-primary" type="submit">SIMPAN PENGATURAN</button>
  </form>
  <p class="muted mt">Tarif baru berlaku untuk gaji yang belum dibayar.</p>
</section>

<section class="card narrow mt">
  <h3>Data Contoh</h3>
  <p class="muted">Kembalikan semua data ke data contoh awal. Semua perubahan Anda akan hilang.</p>
  <button class="btn btn-danger-outline" type="button" data-modal-open="modal-reset-data"><x-icon name="trash" />Kembalikan Data Contoh</button>
</section>

<div class="modal-overlay" id="modal-reset-data" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Kembalikan data contoh?">
    <h2 class="modal-title">Kembalikan data contoh?</h2>
    <div class="modal-body">
      <p class="modal-text">Semua data yang Anda masukkan akan dihapus dan diganti data contoh.</p>
    </div>
    <form method="POST" action="{{ route('admin.pengaturan.reset') }}">
      @csrf
      <div class="modal-actions">
        <button type="submit" class="btn btn-danger">YA, KEMBALIKAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
      </div>
    </form>
  </div>
</div>
@endsection

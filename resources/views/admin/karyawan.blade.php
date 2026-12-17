@extends('layouts.admin', ['pageTitle' => 'Data Karyawan'])

@section('content')
@php use App\Support\Fmt; @endphp
<div class="toolbar">
  <button class="btn btn-primary" type="button" data-modal-open="modal-add-employee"><x-icon name="plus" />Tambah Karyawan</button>
</div>

<section class="card">
  <h3>Karyawan Aktif ({{ $rows->count() }})</h3>
  <p class="muted">Hasil kerja {{ Fmt::monthLabel($month) }}.</p>

  <div class="table-wrap">
    <table class="table table-stack">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Nama Pengguna</th>
          <th class="num">Dicatat</th>
          <th class="num">Terverifikasi</th>
          <th class="num">Menunggu</th>
          <th class="num">Upah Bulan Ini</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($rows as $row)
          <tr>
            <td data-label="Nama"><strong>{{ $row['user']->name }}</strong></td>
            <td data-label="Nama Pengguna">{{ $row['user']->username }}</td>
            <td data-label="Dicatat" class="num">{{ Fmt::pcs($row['dicatat']) }}</td>
            <td data-label="Terverifikasi" class="num">{{ Fmt::pcs($row['terverifikasi']) }}</td>
            <td data-label="Menunggu" class="num">{{ Fmt::pcs($row['menunggu']) }}</td>
            <td data-label="Upah Bulan Ini" class="num">{{ Fmt::rupiah($row['total']) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

{{-- Modal Tambah Karyawan --}}
<div class="modal-overlay" id="modal-add-employee" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Tambah Karyawan">
    <h2 class="modal-title">Tambah Karyawan</h2>
    <form class="form" method="POST" action="{{ route('admin.karyawan.store') }}" novalidate>
      @csrf
      <label class="field">
        <span class="field-label">Nama lengkap</span>
        <input name="nama" value="{{ session('open_modal') === 'modal-add-employee' ? old('nama') : '' }}" autocomplete="off" placeholder="Contoh: Sari Dewi">
      </label>
      <label class="field">
        <span class="field-label">Nama pengguna (untuk masuk)</span>
        <input name="username" value="{{ session('open_modal') === 'modal-add-employee' ? old('username') : '' }}" autocomplete="off" placeholder="Contoh: sari">
        <small>Huruf kecil dan angka, minimal 3 karakter.</small>
      </label>
      <label class="field">
        <span class="field-label">Kata sandi awal</span>
        <input name="password" type="text" autocomplete="off" value="{{ session('open_modal') === 'modal-add-employee' ? old('password', 'user123') : 'user123' }}">
        <small>Minimal 6 karakter.</small>
      </label>
      <label class="field">
        <span class="field-label">Fokus produk</span>
        <select name="produk">
          @foreach ($products as $prod)
            <option value="{{ $prod }}" @selected(session('open_modal') === 'modal-add-employee' && old('produk') === $prod)>{{ $prod }}</option>
          @endforeach
        </select>
      </label>
      @if (session('open_modal') === 'modal-add-employee' && $errors->modal->any())
        <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
      @endif
      <div class="modal-actions">
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>
@endsection

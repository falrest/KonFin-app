@extends('layouts.base')

@section('title', 'KonveksiFin - Digitalisasi Keuangan dan Produksi Usaha Konveksi')
@section('meta')
  <meta name="description" content="Kelola kas, pantau anggaran, validasi hasil produksi, dan hitung rekap gaji dalam satu sistem sederhana.">
@endsection
@section('bodyClass', 'landing-body')

@section('body')
  <header class="land-nav">
    <p class="logo"><x-icon name="shield" />KonveksiFin</p>
    <a class="btn btn-light btn-sm" href="{{ route('login') }}">Masuk</a>
  </header>

  <section class="hero">
    <div class="hero-text">
      <p class="eyebrow">KonveksiFin</p>
      <h1>Digitalisasi Keuangan dan Produksi Usaha Konveksi</h1>
      <p class="hero-desc">Kelola kas, pantau anggaran, validasi hasil produksi, dan hitung rekap gaji dalam satu sistem sederhana.</p>
      <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Masuk ke Sistem</a>
    </div>

    <div class="hero-card" aria-hidden="true">
      <p class="hero-card-label">Alur yang tidak bisa dicurangi</p>
      <ol class="flow">
        <li><b>1</b>Karyawan mencatat hasil kerja</li>
        <li><b>2</b>Barang diserahkan ke Admin</li>
        <li><b>3</b>Admin menghitung barang fisik</li>
        <li><b>4</b>Hanya jumlah fisik yang dihitung sebagai gaji</li>
      </ol>
    </div>
  </section>

  <section class="why">
    <h2>Mengapa KonveksiFin?</h2>
    <div class="why-grid">
      <article class="card why-item">
        <h3>Pencatatan Lebih Rapi</h3>
        <p>Menggantikan pencatatan manual menggunakan buku.</p>
      </article>
      <article class="card why-item">
        <h3>Validasi Produksi</h3>
        <p>Memastikan jumlah barang yang dicatat sesuai dengan barang fisik.</p>
      </article>
      <article class="card why-item">
        <h3>Rekap Gaji Akurat</h3>
        <p>Perhitungan upah berdasarkan hasil produksi yang telah diverifikasi.</p>
      </article>
      <article class="card why-item">
        <h3>Keuangan Terpantau</h3>
        <p>Memudahkan pemilik memantau kas dan anggaran usaha.</p>
      </article>
    </div>
  </section>

  <section class="principles">
    <div><strong>SIMPLE</strong><span>Mudah dipakai, bahkan oleh yang belum terbiasa dengan teknologi.</span></div>
    <div><strong>ACCURATE</strong><span>Data produksi berdasarkan hasil fisik yang telah diverifikasi.</span></div>
    <div><strong>EFFICIENT</strong><span>Kas, anggaran, produksi, dan gaji tanpa administrasi yang rumit.</span></div>
  </section>

  <footer class="land-foot">
    <p>&copy; KonveksiFin &middot; Laravel PHP</p>
  </footer>
@endsection

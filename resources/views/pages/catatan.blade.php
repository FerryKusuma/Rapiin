@extends('layouts.app')

@section('title', 'Catatan · Rapiin')

@section('content')
    <section class="page-header">
        <div><p class="eyebrow">RUANG UNTUK IDE DAN INGATAN</p><h1>Catatanmu</h1><p class="page-subtitle">Simpan hal yang ingin kamu ingat, dengan caramu sendiri.</p></div>
        <button class="button button-primary" type="button" data-demo-action><span aria-hidden="true"><x-icon name="plus" /></span> Tulis catatan</button>
    </section>

    <div class="note-toolbar">
        <div class="note-categories"><button class="filter-chip selected" type="button" data-note-filter="all">Semua catatan <span>12</span></button><button class="filter-chip" type="button" data-note-filter="Ide">Ide <span>4</span></button><button class="filter-chip" type="button" data-note-filter="Pribadi">Pribadi <span>5</span></button><button class="filter-chip" type="button" data-note-filter="Pekerjaan">Pekerjaan <span>3</span></button></div>
        <button class="filter-chip" type="button" data-demo-action>Terbaru⌄</button>
    </div>

    <section class="note-grid" aria-label="Daftar catatan">
        <article class="note-card note-pinned" data-search-item data-note-category="Pribadi"><div class="note-card-top"><span class="category-pill category-personal">Pribadi</span><button class="pin-button pinned" type="button" aria-label="Catatan disematkan" data-demo-action>◆</button></div><h2>Hal-hal kecil yang bikin hari lebih baik</h2><p>Mulai pagi tanpa buru-buru, sarapan sederhana, dan meluangkan waktu untuk membaca. Tidak harus sempurna, yang penting konsisten.</p><div class="note-card-footer"><span>Diubah hari ini</span><span>3 menit baca</span></div></article>
        <article class="note-card" data-search-item data-note-category="Ide"><div class="note-card-top"><span class="category-pill category-idea">Ide</span><button class="pin-button" type="button" aria-label="Sematkan catatan" data-demo-action>◇</button></div><h2>Ide liburan akhir tahun</h2><p>Coba perjalanan singkat ke tempat yang dekat dengan alam. Cari penginapan kecil, cek transportasi, lalu sisihkan anggaran sedikit demi sedikit.</p><div class="note-card-footer"><span>Diubah kemarin</span><span>2 menit baca</span></div></article>
        <article class="note-card note-yellow" data-search-item data-note-category="Pekerjaan"><div class="note-card-top"><span class="category-pill category-work">Pekerjaan</span><button class="pin-button" type="button" aria-label="Sematkan catatan" data-demo-action>◇</button></div><h2>Catatan rapat tim desain</h2><p>Fokus sprint berikutnya: alur onboarding, konsistensi komponen, dan pengujian dengan pengguna. Tindak lanjut sebelum Jumat.</p><div class="note-card-footer"><span>Diubah 2 hari lalu</span><span>4 menit baca</span></div></article>
        <article class="note-card note-green" data-search-item data-note-category="Pribadi"><div class="note-card-top"><span class="category-pill category-personal">Pribadi</span><button class="pin-button" type="button" aria-label="Sematkan catatan" data-demo-action>◇</button></div><h2>Resep sup sayur favorit</h2><p>Wortel, kentang, buncis, bawang putih, merica, dan sedikit daun bawang. Masak sederhana untuk makan malam yang hangat.</p><div class="note-card-footer"><span>Diubah 5 hari lalu</span><span>1 menit baca</span></div></article>
        <article class="note-card" data-search-item data-note-category="Ide"><div class="note-card-top"><span class="category-pill category-idea">Ide</span><button class="pin-button" type="button" aria-label="Sematkan catatan" data-demo-action>◇</button></div><h2>Buku yang ingin dibaca</h2><p>Tambahkan buku tentang pengelolaan uang, desain yang berpusat pada manusia, dan satu novel untuk dibaca di akhir pekan.</p><div class="note-card-footer"><span>Diubah 1 minggu lalu</span><span>2 menit baca</span></div></article>
        <article class="note-add-card" role="button" tabindex="0" data-demo-action><span class="note-add-icon"><x-icon name="plus" /></span><strong>Buat catatan baru</strong><small>Mulai tulis ide yang muncul</small></article>
    </section>
    <div class="empty-filter" data-filter-empty hidden>Tidak ada catatan yang cocok dengan pilihan ini.</div>
@endsection

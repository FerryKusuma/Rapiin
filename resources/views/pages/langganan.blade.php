@extends('layouts.app')

@section('title', 'Langganan · Rapiin')

@section('content')
    <section class="page-header">
        <div><p class="eyebrow">RUANG YANG TUMBUH BERSAMAMU</p><h1>Pilih ruang yang sesuai</h1><p class="page-subtitle">Mulai sederhana, tingkatkan saat kebutuhanmu bertambah.</p></div>
    </section>

    <section class="subscription-current"><div class="current-plan-icon"><x-icon name="sparkles" /></div><div><span class="eyebrow">PAKET SAAT INI</span><h2>Ruang Free</h2><p>Kamu sedang melihat pratinjau paket. Belum ada langganan aktif.</p></div><span class="status-pill status-active">Paket Free</span></section>

    <div class="billing-note"><span aria-hidden="true">i</span> Semua harga ditampilkan dalam Rupiah. Pembayaran belum diaktifkan di pratinjau ini.</div>
    <section class="plan-grid" aria-label="Pilihan paket Rapiin">
        <article class="plan-card"><div class="plan-card-heading"><span class="plan-symbol plan-free"><x-icon name="target" /></span><span class="status-pill status-planned">MULAI GRATIS</span></div><h2>Free</h2><p>Semua yang kamu butuhkan untuk mulai menata keseharian.</p><div class="plan-price"><strong>Rp0</strong><span>/ selamanya</span></div><button class="button button-secondary button-full" type="button" disabled>Paket yang digunakan</button><ul class="plan-features"><li><span><x-icon name="check" /></span>Maksimal 50 catatan</li><li><span><x-icon name="check" /></span>Maksimal 30 tugas aktif</li><li><span><x-icon name="check" /></span>100 transaksi per bulan</li><li><span><x-icon name="check" /></span>Hingga 3 habits</li><li><span><x-icon name="check" /></span>Grafik keuangan dasar</li><li><span><x-icon name="check" /></span>Dashboard standar</li></ul></article>
        <article class="plan-card plan-featured"><div class="popular-label">PALING FLEKSIBEL</div><div class="plan-card-heading"><span class="plan-symbol plan-premium"><x-icon name="sparkles" /></span><span class="status-pill status-premium">PREMIUM</span></div><h2>Premium</h2><p>Lebih leluasa untuk semua rencana dan perkembanganmu.</p><div class="plan-price"><strong>Rp19.000</strong><span>/ bulan</span></div><div class="yearly-price">atau Rp190.000 / tahun <span>hemat 2 bulan</span></div><button class="button button-primary button-full" type="button" data-demo-action>Jelajahi Premium <span aria-hidden="true">→</span></button><ul class="plan-features"><li><span><x-icon name="check" /></span>Catatan, tugas, transaksi tanpa batas</li><li><span><x-icon name="check" /></span>Habits tanpa batas</li><li><span><x-icon name="check" /></span>Grafik dan laporan lebih lengkap</li><li><span><x-icon name="check" /></span>Export PDF dan Excel</li><li><span><x-icon name="check" /></span>Tema tambahan</li><li><span><x-icon name="check" /></span>Laporan bulanan terperinci</li></ul></article>
    </section>

    <article class="panel payment-history"><div class="panel-heading"><div><h2>Riwayat pembayaran</h2><p>Transaksi paket akan muncul di sini</p></div><button class="button button-quiet" type="button" data-demo-action>Butuh bantuan?</button></div><div class="empty-state"><span class="empty-icon"><x-icon name="notes" /></span><strong>Belum ada riwayat pembayaran</strong><p>Riwayat pembayaran akan tersedia setelah sistem langganan diaktifkan.</p></div></article>
    <p class="subscription-footnote">Harga adalah contoh sesuai paket Rapiin. Tombol langganan belum memulai pembayaran atau mengirim data apa pun.</p>
@endsection

@extends('layouts.app')

@section('title', 'Admin · Rapiin')

@section('content')
    <div class="admin-page">
        <section class="page-header admin-page-header">
            <div>
                <p class="eyebrow">ADMINISTRASI PLATFORM</p>
                <h1>Pusat kendali Rapiin</h1>
                <p class="page-subtitle">Pantau pengguna, langganan, dan kesehatan platform dari satu tempat.</p>
            </div>
            <div class="admin-header-tools">
                <span class="admin-demo-badge"><i></i> Pratinjau · data contoh</span>
                <button class="button button-secondary" type="button" data-demo-action>
                    <x-icon name="download" />
                    <span>Ekspor ringkasan</span>
                </button>
            </div>
        </section>

        <section class="metric-grid admin-metrics" aria-label="Ringkasan platform">
            <article class="metric-card">
                <div class="metric-top"><span>Total pengguna</span><span class="metric-icon blue"><x-icon name="users" /></span></div>
                <strong class="metric-value">2.485</strong>
                <span class="metric-foot"><span class="trend-up">↑ 12,4%</span> bulan ini</span>
            </article>
            <article class="metric-card">
                <div class="metric-top"><span>Pengguna Premium</span><span class="metric-icon violet"><x-icon name="sparkles" /></span></div>
                <strong class="metric-value">386</strong>
                <span class="metric-foot">15,5% dari semua akun</span>
            </article>
            <article class="metric-card">
                <div class="metric-top"><span>Pendapatan bulan ini</span><span class="metric-icon green"><x-icon name="circle-dollar" /></span></div>
                <strong class="metric-value">Rp7,3 jt</strong>
                <span class="metric-foot"><span class="trend-up">↑ 9,1%</span> dibanding November</span>
            </article>
            <article class="metric-card">
                <div class="metric-top"><span>Perlu ditinjau</span><span class="metric-icon amber"><x-icon name="clock" /></span></div>
                <strong class="metric-value">8</strong>
                <span class="metric-foot">4 pengaduan · 4 pembayaran</span>
            </article>
        </section>

        <section class="content-grid admin-overview-grid" aria-label="Analitik platform">
            <article class="panel admin-chart-panel">
                <div class="panel-heading">
                    <div><h2>Pendapatan langganan</h2><p>Performa enam bulan terakhir · data contoh</p></div>
                    <span class="admin-chart-total">Rp7,3 jt <small>bulan ini</small></span>
                </div>
                <div class="admin-chart" role="img" aria-label="Grafik pendapatan contoh dari Juli hingga Desember, menunjukkan tren meningkat">
                    <div class="admin-chart-grid" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                    <div class="admin-chart-columns" aria-hidden="true">
                        <div class="admin-chart-month"><span class="admin-chart-bars"><i class="admin-bar-revenue" style="height: 38%"></i><i class="admin-bar-refund" style="height: 17%"></i></span><small>Jul</small></div>
                        <div class="admin-chart-month"><span class="admin-chart-bars"><i class="admin-bar-revenue" style="height: 48%"></i><i class="admin-bar-refund" style="height: 20%"></i></span><small>Agu</small></div>
                        <div class="admin-chart-month"><span class="admin-chart-bars"><i class="admin-bar-revenue" style="height: 55%"></i><i class="admin-bar-refund" style="height: 18%"></i></span><small>Sep</small></div>
                        <div class="admin-chart-month"><span class="admin-chart-bars"><i class="admin-bar-revenue" style="height: 63%"></i><i class="admin-bar-refund" style="height: 25%"></i></span><small>Okt</small></div>
                        <div class="admin-chart-month"><span class="admin-chart-bars"><i class="admin-bar-revenue" style="height: 73%"></i><i class="admin-bar-refund" style="height: 22%"></i></span><small>Nov</small></div>
                        <div class="admin-chart-month"><span class="admin-chart-bars"><i class="admin-bar-revenue" style="height: 88%"></i><i class="admin-bar-refund" style="height: 28%"></i></span><small>Des</small></div>
                    </div>
                </div>
                <div class="admin-chart-legend"><span><i class="admin-legend-revenue"></i>Pendapatan</span><span><i class="admin-legend-refund"></i>Pembatalan</span></div>
            </article>

            <article class="panel admin-distribution-panel">
                <div class="panel-heading"><div><h2>Distribusi paket</h2><p>Komposisi pengguna aktif</p></div></div>
                <div class="admin-distribution-row">
                    <div><span>Free</span><strong>2.099 <small>84,5%</small></strong></div>
                    <div class="admin-distribution-track" role="progressbar" aria-label="Pengguna paket Free" aria-valuemin="0" aria-valuemax="100" aria-valuenow="84.5"><span style="width: 84.5%"></span></div>
                </div>
                <div class="admin-distribution-row">
                    <div><span>Premium</span><strong>386 <small>15,5%</small></strong></div>
                    <div class="admin-distribution-track premium" role="progressbar" aria-label="Pengguna paket Premium" aria-valuemin="0" aria-valuemax="100" aria-valuenow="15.5"><span style="width: 15.5%"></span></div>
                </div>
                <div class="admin-review-callout">
                    <span class="admin-review-icon"><x-icon name="info" /></span>
                    <span><strong>8 item menunggu tinjauan</strong><small>Periksa pengaduan dan status pembayaran.</small></span>
                    <a href="#admin-complaints" aria-label="Lihat pengaduan yang perlu ditinjau"><x-icon name="arrow-up-right" /></a>
                </div>
            </article>
        </section>

        <nav class="admin-tabs" aria-label="Bagian administrasi">
            <a class="admin-tab active" href="#admin-users" aria-current="location">Pengguna <span>2.485</span></a>
            <a class="admin-tab" href="#admin-payments">Pembayaran <span>12</span></a>
            <a class="admin-tab" href="#admin-catalog">Paket & kategori</a>
            <a class="admin-tab" href="#admin-faq">FAQ</a>
            <a class="admin-tab" href="#admin-complaints">Pengaduan <span class="tab-alert">4</span></a>
            <a class="admin-tab" href="#admin-activity">Aktivitas</a>
        </nav>

        <article class="panel table-panel admin-user-panel admin-anchor" id="admin-users">
            <div class="panel-heading">
                <div><h2>Pengguna terbaru</h2><p>Contoh tampilan pengelolaan akun</p></div>
                <div class="table-tools">
                    <select aria-label="Filter paket pengguna" data-admin-plan-filter>
                        <option value="all">Semua paket</option>
                        <option value="free">Free</option>
                        <option value="premium">Premium</option>
                    </select>
                    <button class="button button-quiet" type="button" data-demo-action>Ekspor daftar</button>
                </div>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>PENGGUNA</th><th>PAKET</th><th>BERGABUNG</th><th>STATUS</th><th class="align-right">AKSI</th></tr></thead>
                    <tbody>
                        <tr data-search-item data-admin-plan="premium"><td><span class="user-cell"><i class="user-avatar avatar-green">RA</i><span><strong class="table-primary">Rina Amelia</strong><small class="table-secondary">rina.amelia@example.test</small></span></span></td><td><span class="status-pill status-premium">Premium</span></td><td>28 Des 2026</td><td><span class="account-status"><i></i>Aktif</span></td><td class="align-right"><button class="more-button" type="button" aria-label="Opsi pengguna Rina Amelia" data-demo-action>···</button></td></tr>
                        <tr data-search-item data-admin-plan="free"><td><span class="user-cell"><i class="user-avatar avatar-blue">DP</i><span><strong class="table-primary">Dimas Pratama</strong><small class="table-secondary">dimas.p@example.test</small></span></span></td><td><span class="status-pill status-planned">Free</span></td><td>27 Des 2026</td><td><span class="account-status"><i></i>Aktif</span></td><td class="align-right"><button class="more-button" type="button" aria-label="Opsi pengguna Dimas Pratama" data-demo-action>···</button></td></tr>
                        <tr data-search-item data-admin-plan="premium"><td><span class="user-cell"><i class="user-avatar avatar-amber">SL</i><span><strong class="table-primary">Siti Lestari</strong><small class="table-secondary">siti.l@example.test</small></span></span></td><td><span class="status-pill status-premium">Premium</span></td><td>26 Des 2026</td><td><span class="account-status"><i></i>Aktif</span></td><td class="align-right"><button class="more-button" type="button" aria-label="Opsi pengguna Siti Lestari" data-demo-action>···</button></td></tr>
                        <tr data-search-item data-admin-plan="free"><td><span class="user-cell"><i class="user-avatar avatar-violet">AF</i><span><strong class="table-primary">Andi Firmansyah</strong><small class="table-secondary">andi.f@example.test</small></span></span></td><td><span class="status-pill status-planned">Free</span></td><td>25 Des 2026</td><td><span class="account-status pending-account"><i></i>Verifikasi</span></td><td class="align-right"><button class="more-button" type="button" aria-label="Opsi pengguna Andi Firmansyah" data-demo-action>···</button></td></tr>
                        <tr data-filter-empty hidden><td colspan="5">Tidak ada pengguna yang cocok dengan pencarian atau filter ini.</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="table-footer"><span>Menampilkan 4 dari 2.485 pengguna (contoh)</span><div class="pagination"><button type="button" disabled aria-label="Halaman sebelumnya">‹</button><button class="current-page" type="button" aria-current="page">1</button><button type="button" data-demo-action>2</button><button type="button" data-demo-action>3</button><button type="button" data-demo-action aria-label="Halaman berikutnya">›</button></div></div>
        </article>

        <section class="content-grid admin-bottom-grid" aria-label="Tinjauan transaksi dan dukungan">
            <article class="panel admin-anchor" id="admin-payments">
                <div class="panel-heading"><div><h2>Pembayaran terbaru</h2><p>Contoh status transaksi langganan</p></div><button class="text-link" type="button" data-demo-action>Lihat semua →</button></div>
                <div class="payment-list">
                    <div><span class="payment-avatar avatar-green">RA</span><span><strong>Rina Amelia</strong><small>Premium bulanan · 28 Des</small></span><strong>Rp19.000</strong><i class="payment-success"><x-icon name="check" /></i></div>
                    <div><span class="payment-avatar avatar-blue">SL</span><span><strong>Siti Lestari</strong><small>Premium tahunan · 27 Des</small></span><strong>Rp190.000</strong><i class="payment-success"><x-icon name="check" /></i></div>
                    <div><span class="payment-avatar avatar-amber">BW</span><span><strong>Budi Wibowo</strong><small>Premium bulanan · 26 Des</small></span><strong>Rp19.000</strong><i class="payment-pending"><x-icon name="clock" /></i></div>
                </div>
                <div class="admin-panel-footer"><span>2 berhasil · 1 menunggu</span><button class="text-link" type="button" data-demo-action>Kelola pembayaran <x-icon name="arrow-up-right" /></button></div>
            </article>
            <article class="panel admin-anchor" id="admin-complaints">
                <div class="panel-heading"><div><h2>Pengaduan terbaru</h2><p>Perlu perhatian tim dukungan</p></div><span class="status-pill status-attention">4 baru</span></div>
                <div class="complaint-list">
                    <div><span class="complaint-dot"></span><span><strong>Perlu bantuan mengubah email</strong><small>Akun pengguna · 2 jam lalu</small></span><span class="priority priority-medium">Normal</span></div>
                    <div><span class="complaint-dot high-dot"></span><span><strong>Pembayaran belum terkonfirmasi</strong><small>Langganan · 5 jam lalu</small></span><span class="priority priority-high">Penting</span></div>
                </div>
                <div class="admin-panel-footer"><span>2 dari 4 pengaduan terbaru</span><button class="text-link" type="button" data-demo-action>Tinjau antrean <x-icon name="arrow-up-right" /></button></div>
            </article>
        </section>

        <section class="panel admin-catalog-panel admin-anchor" id="admin-catalog">
            <div class="panel-heading"><div><h2>Paket dan kategori</h2><p>Ringkasan konfigurasi yang tersedia di platform</p></div><button class="button button-quiet" type="button" data-demo-action>Kelola katalog</button></div>
            <div class="admin-catalog-grid">
                <article class="admin-catalog-card">
                    <div class="admin-catalog-title"><span class="admin-catalog-icon"><x-icon name="sparkles" /></span><span><strong>Paket langganan</strong><small>Harga dan jumlah pengguna</small></span></div>
                    <div class="admin-plan-list">
                        <div class="admin-plan-row"><span><strong>Free</strong><small>Fitur dasar personal</small></span><span><strong>Rp0</strong><small>2.099 pengguna</small></span><span class="admin-live-status">Aktif</span></div>
                        <div class="admin-plan-row"><span><strong>Premium bulanan</strong><small>Tagihan setiap bulan</small></span><span><strong>Rp19.000</strong><small>271 pengguna</small></span><span class="admin-live-status">Aktif</span></div>
                        <div class="admin-plan-row"><span><strong>Premium tahunan</strong><small>Tagihan setiap tahun</small></span><span><strong>Rp190.000</strong><small>115 pengguna</small></span><span class="admin-live-status">Aktif</span></div>
                    </div>
                </article>
                <article class="admin-catalog-card">
                    <div class="admin-catalog-title"><span class="admin-catalog-icon"><x-icon name="filter" /></span><span><strong>Kategori keuangan</strong><small>Contoh kategori transaksi</small></span></div>
                    <div class="admin-category-list">
                        <div><span class="admin-category-dot category-mint"></span><span><strong>Makanan & minuman</strong><small>Pengeluaran · 18 subkategori</small></span><span>Aktif</span></div>
                        <div><span class="admin-category-dot category-blue"></span><span><strong>Transportasi</strong><small>Pengeluaran · 8 subkategori</small></span><span>Aktif</span></div>
                        <div><span class="admin-category-dot category-amber"></span><span><strong>Gaji & pendapatan</strong><small>Pemasukan · 5 subkategori</small></span><span>Aktif</span></div>
                        <div><span class="admin-category-dot category-violet"></span><span><strong>Kesehatan</strong><small>Pengeluaran · 6 subkategori</small></span><span>Aktif</span></div>
                    </div>
                </article>
            </div>
        </section>

        <section class="panel admin-faq-panel admin-anchor" id="admin-faq">
            <div class="panel-heading"><div><h2>FAQ dan pusat bantuan</h2><p>Konten bantuan untuk pertanyaan yang sering diajukan</p></div><button class="button button-quiet" type="button" data-demo-action>Tambah FAQ <x-icon name="plus" /></button></div>
            <div class="admin-faq-list">
                <div><span class="admin-faq-number">01</span><span><strong>Bagaimana cara mengubah paket langganan?</strong><small>Langganan · Diperbarui 12 Des 2026</small></span><span class="admin-live-status">Terbit</span><button class="more-button" type="button" aria-label="Opsi FAQ mengubah paket" data-demo-action>···</button></div>
                <div><span class="admin-faq-number">02</span><span><strong>Bagaimana cara mengatur ulang kata sandi?</strong><small>Akun · Diperbarui 8 Des 2026</small></span><span class="admin-live-status">Terbit</span><button class="more-button" type="button" aria-label="Opsi FAQ mengatur ulang kata sandi" data-demo-action>···</button></div>
                <div><span class="admin-faq-number">03</span><span><strong>Apakah data saya bisa diekspor?</strong><small>Privasi · Diperbarui 2 Des 2026</small></span><span class="admin-live-status">Terbit</span><button class="more-button" type="button" aria-label="Opsi FAQ ekspor data" data-demo-action>···</button></div>
            </div>
        </section>

        <section class="panel table-panel admin-activity-panel admin-anchor" id="admin-activity">
            <div class="panel-heading"><div><h2>Log aktivitas</h2><p>Contoh jejak aktivitas terbaru di platform</p></div><button class="button button-quiet" type="button" data-demo-action>Unduh log <x-icon name="download" /></button></div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>AKTIVITAS</th><th>PELAKU</th><th>WAKTU</th><th>HASIL</th></tr></thead>
                    <tbody>
                        <tr><td><strong class="table-primary">Berlangganan Premium tahunan</strong><small class="table-secondary">Pembayaran · #PAY-1042</small></td><td>Siti Lestari</td><td>27 Des 2026, 14.32</td><td><span class="admin-live-status">Berhasil</span></td></tr>
                        <tr><td><strong class="table-primary">Mengirim laporan kendala</strong><small class="table-secondary">Dukungan · #SUP-208</small></td><td>Budi Wibowo</td><td>27 Des 2026, 11.08</td><td><span class="status-pill status-attention">Ditinjau</span></td></tr>
                        <tr><td><strong class="table-primary">Membuat akun baru</strong><small class="table-secondary">Registrasi · #USR-2485</small></td><td>Andi Firmansyah</td><td>26 Des 2026, 09.41</td><td><span class="admin-live-status">Berhasil</span></td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="admin-notice" role="note"><strong>Catatan keamanan:</strong> halaman ini hanya pratinjau UI dengan data contoh. Autentikasi admin, otorisasi, dan koneksi data belum tersedia; jangan gunakan untuk mengelola akun atau pembayaran produksi.</div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Keuangan · Rapiin')

@section('content')
    <section class="page-header">
        <div><p class="eyebrow">KEUANGAN PRIBADI</p><h1>Keuangan</h1><p class="page-subtitle">Pahami arus uangmu, lalu rencanakan langkah berikutnya.</p></div>
        <button class="button button-primary" type="button" data-demo-action><span aria-hidden="true"><x-icon name="plus" /></span> Tambah transaksi</button>
    </section>

    <div class="filter-row">
        <button class="filter-chip selected" type="button" data-demo-action>Desember 2026⌄</button>
        <button class="filter-chip" type="button" data-demo-action>Semua kategori⌄</button>
        <button class="filter-chip" type="button" data-demo-action>Unduh laporan <span aria-hidden="true">↓</span></button>
    </div>

    <section class="metric-grid finance-metrics" aria-label="Ringkasan keuangan bulan ini">
        <article class="metric-card"><div class="metric-top"><span>Total saldo</span><span class="metric-icon green"><x-icon name="arrow-up-right" /></span></div><strong class="metric-value">Rp8.450.000</strong><span class="metric-foot">Di seluruh akun</span></article>
        <article class="metric-card"><div class="metric-top"><span>Pemasukan</span><span class="metric-icon blue"><x-icon name="plus" /></span></div><strong class="metric-value">Rp12.500.000</strong><span class="metric-foot"><span class="trend-up">↑ 12%</span> vs November</span></article>
        <article class="metric-card"><div class="metric-top"><span>Pengeluaran</span><span class="metric-icon amber">−</span></div><strong class="metric-value">Rp4.050.000</strong><span class="metric-foot"><span class="trend-down">↓ 4,5%</span> vs November</span></article>
        <article class="metric-card"><div class="metric-top"><span>Sisa anggaran</span><span class="metric-icon violet"><x-icon name="target" /></span></div><strong class="metric-value">Rp1.950.000</strong><span class="metric-foot">Dari anggaran Rp6.000.000</span></article>
    </section>

    <section class="content-grid finance-grid">
        <article class="panel">
            <div class="panel-heading"><div><h2>Arus kas</h2><p>Perbandingan pemasukan dan pengeluaran</p></div><button class="filter-chip" type="button" data-demo-action>6 bulan⌄</button></div>
            <div class="chart-legend"><span><i class="legend-dot income-dot"></i>Pemasukan</span><span><i class="legend-dot expense-dot"></i>Pengeluaran</span></div>
            <div class="bar-chart finance-chart" aria-label="Grafik contoh arus kas enam bulan">
                <div class="chart-y-labels"><span>Rp15jt</span><span>Rp10jt</span><span>Rp5jt</span><span>Rp0</span></div>
                <div class="chart-plot"><div class="chart-grid-lines"><i></i><i></i><i></i><i></i></div><div class="bar-groups">
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:67%"></i><i class="bar expense-bar" style="height:30%"></i></div><span>Jul</span></div>
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:80%"></i><i class="bar expense-bar" style="height:42%"></i></div><span>Agu</span></div>
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:72%"></i><i class="bar expense-bar" style="height:35%"></i></div><span>Sep</span></div>
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:88%"></i><i class="bar expense-bar" style="height:39%"></i></div><span>Okt</span></div>
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:74%"></i><i class="bar expense-bar" style="height:45%"></i></div><span>Nov</span></div>
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:94%"></i><i class="bar expense-bar" style="height:34%"></i></div><span>Des</span></div>
                </div></div>
            </div>
        </article>
        <article class="panel">
            <div class="panel-heading"><div><h2>Anggaran bulanan</h2><p>Pengeluaran dibanding batas kategori</p></div><a class="text-link" href="#transaksi">Rincian <span aria-hidden="true">→</span></a></div>
            <div class="budget-list">
                <div class="budget-row"><div class="budget-title"><span><i class="category-dot dot-food"></i>Makanan</span><strong>Rp1.250.000 <small>/ Rp1.800.000</small></strong></div><div class="progress-track"><span class="progress-green" style="width:69%"></span></div></div>
                <div class="budget-row"><div class="budget-title"><span><i class="category-dot dot-home"></i>Rumah</span><strong>Rp1.400.000 <small>/ Rp1.500.000</small></strong></div><div class="progress-track"><span class="progress-amber" style="width:93%"></span></div></div>
                <div class="budget-row"><div class="budget-title"><span><i class="category-dot dot-travel"></i>Transportasi</span><strong>Rp540.000 <small>/ Rp900.000</small></strong></div><div class="progress-track"><span class="progress-blue" style="width:60%"></span></div></div>
                <div class="budget-row"><div class="budget-title"><span><i class="category-dot dot-life"></i>Gaya hidup</span><strong>Rp310.000 <small>/ Rp700.000</small></strong></div><div class="progress-track"><span class="progress-violet" style="width:44%"></span></div></div>
            </div>
        </article>
    </section>

    <article class="panel table-panel" id="transaksi">
        <div class="panel-heading"><div><h2>Transaksi terbaru</h2><p>Semua pemasukan dan pengeluaran yang dicatat</p></div><div class="table-tools"><select aria-label="Filter jenis transaksi" data-demo-action><option>Semua transaksi</option><option>Pemasukan</option><option>Pengeluaran</option></select><button class="button button-quiet" type="button" data-demo-action>Filter</button></div></div>
        <div class="table-scroll"><table class="data-table"><thead><tr><th>TRANSAKSI</th><th>KATEGORI</th><th>TANGGAL</th><th>METODE</th><th class="align-right">JUMLAH</th></tr></thead><tbody>
            <tr data-search-item><td><span class="table-primary">Gaji bulanan</span><span class="table-secondary">Gaji dan bonus</span></td><td><span class="category-pill">Pemasukan</span></td><td>28 Des 2026</td><td>Transfer bank</td><td class="amount-positive">+ Rp12.000.000</td></tr>
            <tr data-search-item><td><span class="table-primary">Belanja mingguan</span><span class="table-secondary">Supermarket</span></td><td><span class="category-pill category-food">Makanan</span></td><td>27 Des 2026</td><td>Kartu debit</td><td class="align-right">− Rp485.000</td></tr>
            <tr data-search-item><td><span class="table-primary">Tagihan listrik</span><span class="table-secondary">PLN pascabayar</span></td><td><span class="category-pill category-home">Rumah</span></td><td>26 Des 2026</td><td>E-wallet</td><td class="align-right">− Rp350.000</td></tr>
            <tr data-search-item><td><span class="table-primary">Makan siang</span><span class="table-secondary">Warung dekat kantor</span></td><td><span class="category-pill category-food">Makanan</span></td><td>26 Des 2026</td><td>Tunai</td><td class="align-right">− Rp45.000</td></tr>
            <tr data-search-item><td><span class="table-primary">Proyek desain</span><span class="table-secondary">Pekerjaan lepas</span></td><td><span class="category-pill">Pemasukan</span></td><td>24 Des 2026</td><td>Transfer bank</td><td class="amount-positive">+ Rp500.000</td></tr>
        </tbody></table></div>
        <div class="table-footer"><span>Menampilkan 5 dari 24 transaksi</span><div class="pagination"><button type="button" aria-label="Halaman sebelumnya" disabled>‹</button><button type="button" class="current-page">1</button><button type="button" data-demo-action>2</button><button type="button" data-demo-action>3</button><button type="button" aria-label="Halaman berikutnya" data-demo-action>›</button></div></div>
    </article>
@endsection

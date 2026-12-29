@extends('layouts.app')

@section('title', 'Analytics · Rapiin')

@section('content')
    <section class="page-header">
        <div><p class="eyebrow">MELIHAT PERJALANANMU</p><h1>Kenali progresmu</h1><p class="page-subtitle">Ringkasan ini membantu melihat pola, bukan menilai diri sendiri.</p></div>
        <button class="filter-chip" type="button" data-demo-action>6 bulan terakhir⌄</button>
    </section>

    <section class="metric-grid analytics-metrics">
        <article class="metric-card"><div class="metric-top"><span>Total pemasukan</span><span class="metric-icon blue"><x-icon name="arrow-up-right" /></span></div><strong class="metric-value">Rp72,4 jt</strong><span class="metric-foot"><span class="trend-up">↑ 8,4%</span> dibanding periode lalu</span></article>
        <article class="metric-card"><div class="metric-top"><span>Total pengeluaran</span><span class="metric-icon amber">↘</span></div><strong class="metric-value">Rp28,6 jt</strong><span class="metric-foot"><span class="trend-down">↓ 2,1%</span> dibanding periode lalu</span></article>
        <article class="metric-card"><div class="metric-top"><span>Tugas terselesaikan</span><span class="metric-icon green"><x-icon name="check" /></span></div><strong class="metric-value">86%</strong><span class="metric-foot">52 dari 60 tugas</span></article>
        <article class="metric-card"><div class="metric-top"><span>Rata-rata kebiasaan</span><span class="metric-icon violet"><x-icon name="clock" /></span></div><strong class="metric-value">5,2 <span class="metric-unit">hari/minggu</span></strong><span class="metric-foot"><span class="trend-up">↑ 0,8 hari</span> dari bulan lalu</span></article>
    </section>

    <section class="content-grid analytics-grid">
        <article class="panel">
            <div class="panel-heading"><div><h2>Arus keuangan</h2><p>Perbandingan jumlah per bulan · Rupiah</p></div><div class="chart-legend compact-legend"><span><i class="legend-dot income-dot"></i>Pemasukan</span><span><i class="legend-dot expense-dot"></i>Pengeluaran</span></div></div>
            <div class="bar-chart analytics-chart" aria-label="Grafik contoh arus keuangan enam bulan">
                <div class="chart-y-labels"><span>Rp15jt</span><span>Rp10jt</span><span>Rp5jt</span><span>Rp0</span></div><div class="chart-plot"><div class="chart-grid-lines"><i></i><i></i><i></i><i></i></div><div class="bar-groups">
                    <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:67%"></i><i class="bar expense-bar" style="height:30%"></i></div><span>Jul</span></div><div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:80%"></i><i class="bar expense-bar" style="height:42%"></i></div><span>Agu</span></div><div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:72%"></i><i class="bar expense-bar" style="height:35%"></i></div><span>Sep</span></div><div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:88%"></i><i class="bar expense-bar" style="height:39%"></i></div><span>Okt</span></div><div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:74%"></i><i class="bar expense-bar" style="height:45%"></i></div><span>Nov</span></div><div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:94%"></i><i class="bar expense-bar" style="height:34%"></i></div><span>Des</span></div>
                </div></div>
            </div>
        </article>
        <article class="panel">
            <div class="panel-heading"><div><h2>Komposisi pengeluaran</h2><p>Ke mana uangmu pergi</p></div></div>
            <div class="spending-total"><strong>Rp28.600.000</strong><small>Total 6 bulan</small></div>
            <div class="category-breakdown"><div><span><i class="category-dot dot-food"></i>Makanan</span><strong>32% <small>Rp9,15 jt</small></strong></div><div class="mini-track"><i class="progress-green" style="width:32%"></i></div><div><span><i class="category-dot dot-home"></i>Rumah</span><strong>28% <small>Rp8,0 jt</small></strong></div><div class="mini-track"><i class="progress-blue" style="width:28%"></i></div><div><span><i class="category-dot dot-travel"></i>Transportasi</span><strong>18% <small>Rp5,15 jt</small></strong></div><div class="mini-track"><i class="progress-amber" style="width:18%"></i></div><div><span><i class="category-dot dot-life"></i>Lainnya</span><strong>22% <small>Rp6,3 jt</small></strong></div><div class="mini-track"><i class="progress-violet" style="width:22%"></i></div></div>
        </article>
    </section>

    <section class="content-grid analytics-lower-grid">
        <article class="panel"><div class="panel-heading"><div><h2>Perkembangan tugas</h2><p>Rasio tugas selesai dalam enam bulan</p></div><span class="trend-up">Rata-rata 86%</span></div><div class="task-analytics"><div class="task-ring"><div><strong>86%</strong><small>selesai</small></div></div><div class="task-analytics-legend"><span><i class="legend-dot income-dot"></i>Selesai <strong>52 tugas</strong></span><span><i class="legend-dot expense-dot"></i>Belum selesai <strong>8 tugas</strong></span><p>Waktu paling produktifmu: Selasa, pukul 09.00–12.00.</p></div></div></article>
        <article class="insight-card"><span class="insight-icon"><x-icon name="sparkles" /></span><p class="eyebrow">INSIGHT BULAN INI</p><h2>Pengeluaranmu lebih terarah.</h2><p>Pengeluaran kategori makanan turun 8% dibanding bulan lalu. Teruskan kebiasaan merencanakan belanja.</p><a class="text-link" href="{{ route('keuangan') }}">Buka keuangan <span aria-hidden="true">→</span></a></article>
    </section>
@endsection

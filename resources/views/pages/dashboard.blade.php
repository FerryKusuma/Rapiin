@extends('layouts.app')

@section('title', 'Dashboard · Rapiin')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">SELASA, 29 DESEMBER 2026</p>
            <h1>Ringkasan harimu, Nadia</h1>
            <p class="page-subtitle">Pelan-pelan saja. Ini hal penting yang sedang berjalan.</p>
        </div>
        <button class="button button-primary" type="button" data-demo-action><span aria-hidden="true"><x-icon name="plus" /></span> Catat transaksi</button>
    </section>

    <section class="metric-grid" aria-label="Ringkasan keuangan">
        <article class="metric-card">
            <div class="metric-top"><span>Saldo keseluruhan</span><span class="metric-icon green"><x-icon name="arrow-up-right" /></span></div>
            <strong class="metric-value">Rp8.450.000</strong>
            <span class="metric-foot"><span class="trend-up">↑ 8,2%</span> dari bulan lalu</span>
        </article>
        <article class="metric-card">
            <div class="metric-top"><span>Pemasukan bulan ini</span><span class="metric-icon blue"><x-icon name="plus" /></span></div>
            <strong class="metric-value">Rp12.500.000</strong>
            <span class="metric-foot"><span class="trend-up">↑ 12%</span> dari bulan lalu</span>
        </article>
        <article class="metric-card">
            <div class="metric-top"><span>Pengeluaran bulan ini</span><span class="metric-icon amber">−</span></div>
            <strong class="metric-value">Rp4.050.000</strong>
            <span class="metric-foot"><span class="trend-down">↓ 4,5%</span> lebih hemat</span>
        </article>
        <article class="metric-card">
            <div class="metric-top"><span>Tugas yang selesai</span><span class="metric-icon violet"><x-icon name="check" /></span></div>
            <strong class="metric-value">18 <span class="metric-unit">dari 24</span></strong>
            <span class="metric-foot"><span class="trend-up">75%</span> progres minggu ini</span>
        </article>
    </section>

    <section class="content-grid dashboard-main-grid">
        <article class="panel">
            <div class="panel-heading">
                <div><h2>Arus keuangan</h2><p>Pemasukan dan pengeluaranmu bulan ini</p></div>
                <a class="text-link" href="{{ route('keuangan') }}">Lihat laporan <span aria-hidden="true">→</span></a>
            </div>
            <div class="chart-legend"><span><i class="legend-dot income-dot"></i>Pemasukan</span><span><i class="legend-dot expense-dot"></i>Pengeluaran</span><span class="chart-period">Des 2026⌄</span></div>
            <div class="bar-chart" aria-label="Grafik contoh pemasukan dan pengeluaran per minggu">
                <div class="chart-y-labels"><span>Rp6jt</span><span>Rp4jt</span><span>Rp2jt</span><span>Rp0</span></div>
                <div class="chart-plot">
                    <div class="chart-grid-lines"><i></i><i></i><i></i><i></i></div>
                    <div class="bar-groups">
                        <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:58%"></i><i class="bar expense-bar" style="height:28%"></i></div><span>Minggu 1</span></div>
                        <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:78%"></i><i class="bar expense-bar" style="height:42%"></i></div><span>Minggu 2</span></div>
                        <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:67%"></i><i class="bar expense-bar" style="height:34%"></i></div><span>Minggu 3</span></div>
                        <div class="bar-group"><div class="bar-pair"><i class="bar income-bar" style="height:92%"></i><i class="bar expense-bar" style="height:51%"></i></div><span>Minggu 4</span></div>
                    </div>
                </div>
            </div>
        </article>

        <article class="panel">
            <div class="panel-heading">
                <div><h2>Tugas terdekat</h2><p>Jaga fokus pada satu hal berikutnya</p></div>
                <a class="text-link" href="{{ route('tugas') }}">Semua tugas <span aria-hidden="true">→</span></a>
            </div>
            <div class="compact-list">
                <div class="compact-item" data-search-item><span class="task-check"></span><span class="compact-copy"><strong>Rapikan anggaran Januari</strong><small>Hari ini · 15.00</small></span><span class="priority priority-high">Tinggi</span></div>
                <div class="compact-item" data-search-item><span class="task-check"></span><span class="compact-copy"><strong>Belanja kebutuhan dapur</strong><small>Besok · 10.00</small></span><span class="priority priority-medium">Sedang</span></div>
                <div class="compact-item" data-search-item><span class="task-check"></span><span class="compact-copy"><strong>Baca 20 halaman buku</strong><small>30 Des · 20.00</small></span><span class="priority priority-low">Rendah</span></div>
            </div>
            <a class="panel-bottom-link" href="{{ route('tugas') }}"><x-icon name="plus" /> Tambahkan ke daftar tugas</a>
        </article>
    </section>

    <section class="content-grid dashboard-lower-grid">
        <article class="panel">
            <div class="panel-heading"><div><h2>Langkah menuju tujuan</h2><p>Kemajuan kecil tetap berarti</p></div><a class="text-link" href="{{ route('goals') }}">Lihat goals <span aria-hidden="true">→</span></a></div>
            <div class="goal-progress-row"><div class="goal-title-row"><span><i class="goal-bullet green-bullet"></i>Dana darurat</span><strong>68%</strong></div><div class="progress-track"><span class="progress-green" style="width:68%"></span></div><small>Rp6.800.000 dari Rp10.000.000</small></div>
            <div class="goal-progress-row"><div class="goal-title-row"><span><i class="goal-bullet blue-bullet"></i>Belajar desain</span><strong>42%</strong></div><div class="progress-track"><span class="progress-blue" style="width:42%"></span></div><small>5 dari 12 materi selesai</small></div>
        </article>
        <article class="panel">
            <div class="panel-heading"><div><h2>Habit minggu ini</h2><p>Konsistensi dibangun dari hal sederhana</p></div><a class="text-link" href="{{ route('habits') }}">Tracker <span aria-hidden="true">→</span></a></div>
            <div class="habit-summary"><span class="habit-streak"><span aria-hidden="true"><x-icon name="sparkles" /></span> 5 hari beruntun</span><div class="week-dots"><span class="done">S</span><span class="done">S</span><span class="done">R</span><span class="done">K</span><span class="today">J</span><span>J</span><span>M</span></div><small>Minum air cukup · 4 dari 7 hari</small></div>
        </article>
    </section>

    <article class="panel activity-panel">
        <div class="panel-heading"><div><h2>Aktivitas terbaru</h2><p>Catatan singkat dari ruang pribadimu</p></div><button class="button button-quiet" type="button" data-demo-action>Lihat semua</button></div>
        <div class="activity-list">
            <div class="activity-item"><span class="activity-icon green"><x-icon name="arrow-up-right" /></span><span><strong>Pengeluaran dicatat</strong><small>Makan siang · Rp45.000</small></span><time>12.30</time></div>
            <div class="activity-item"><span class="activity-icon blue"><x-icon name="check" /></span><span><strong>Tugas diselesaikan</strong><small>Membayar tagihan listrik</small></span><time>09.15</time></div>
            <div class="activity-item"><span class="activity-icon amber"><x-icon name="notes" /></span><span><strong>Catatan diperbarui</strong><small>Ide liburan akhir tahun</small></span><time>Kemarin</time></div>
        </div>
    </article>
@endsection

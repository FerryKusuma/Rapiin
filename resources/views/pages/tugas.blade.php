@extends('layouts.app')

@section('title', 'Tugas · Rapiin')

@section('content')
    <section class="page-header">
        <div><p class="eyebrow">RENCANA DAN PRIORITAS</p><h1>Daftar tugas</h1><p class="page-subtitle">Susun pekerjaanmu, satu langkah pada satu waktu.</p></div>
        <button class="button button-primary" type="button" data-demo-action><span aria-hidden="true"><x-icon name="plus" /></span> Tugas baru</button>
    </section>

    <section class="metric-grid task-metrics">
        <article class="metric-card"><div class="metric-top"><span>Semua tugas</span><span class="metric-icon blue"><x-icon name="notes" /></span></div><strong class="metric-value">24</strong><span class="metric-foot">Dalam daftar pribadimu</span></article>
        <article class="metric-card"><div class="metric-top"><span>Belum dikerjakan</span><span class="metric-icon amber"><x-icon name="clock" /></span></div><strong class="metric-value">6</strong><span class="metric-foot">Ada 2 yang perlu perhatian</span></article>
        <article class="metric-card"><div class="metric-top"><span>Sedang berjalan</span><span class="metric-icon violet">↻</span></div><strong class="metric-value">4</strong><span class="metric-foot">Tetap fokus pada prioritas</span></article>
        <article class="metric-card"><div class="metric-top"><span>Selesai minggu ini</span><span class="metric-icon green"><x-icon name="check" /></span></div><strong class="metric-value">18</strong><span class="metric-foot"><span class="trend-up">75%</span> dari target mingguan</span></article>
    </section>

    <article class="panel task-panel">
        <div class="panel-heading"><div><h2>Tugasmu</h2><p>Rabu, 30 Desember · Semua prioritas</p></div><div class="table-tools"><select aria-label="Filter status tugas" data-task-select><option value="all">Semua status</option><option value="todo">Belum dikerjakan</option><option value="doing">Sedang berjalan</option><option value="done">Selesai</option></select><button class="button button-quiet" type="button" data-demo-action>Urutkan⌄</button></div></div>
        <div class="task-filter-row"><button class="filter-chip selected" type="button" data-task-filter="all">Semua <span>24</span></button><button class="filter-chip" type="button" data-task-filter="todo">Belum dikerjakan <span>6</span></button><button class="filter-chip" type="button" data-task-filter="doing">Sedang berjalan <span>4</span></button><button class="filter-chip" type="button" data-task-filter="done">Selesai <span>14</span></button></div>
        <div class="task-list" data-task-list>
            <div class="task-row" data-search-item data-task-status="todo"><button class="task-check" type="button" aria-label="Tandai tugas selesai" data-demo-action></button><span class="task-main"><strong>Rapikan anggaran Januari</strong><small>Keuangan pribadi <span>·</span> Hari ini, 15.00</small></span><span class="priority priority-high">Tinggi</span><span class="task-date overdue-date">Hari ini</span><button class="more-button" type="button" aria-label="Opsi tugas" data-demo-action>···</button></div>
            <div class="task-row" data-search-item data-task-status="doing"><button class="task-check checked" type="button" aria-label="Tandai tugas belum selesai" data-demo-action><x-icon name="check" /></button><span class="task-main"><strong>Siapkan materi presentasi</strong><small>Proyek kantor <span>·</span> Hari ini, 17.30</small></span><span class="priority priority-high">Tinggi</span><span class="task-date">Hari ini</span><button class="more-button" type="button" aria-label="Opsi tugas" data-demo-action>···</button></div>
            <div class="task-row" data-search-item data-task-status="todo"><button class="task-check" type="button" aria-label="Tandai tugas selesai" data-demo-action></button><span class="task-main"><strong>Belanja kebutuhan dapur</strong><small>Rumah <span>·</span> Besok, 10.00</small></span><span class="priority priority-medium">Sedang</span><span class="task-date">Besok</span><button class="more-button" type="button" aria-label="Opsi tugas" data-demo-action>···</button></div>
            <div class="task-row" data-search-item data-task-status="todo"><button class="task-check" type="button" aria-label="Tandai tugas selesai" data-demo-action></button><span class="task-main"><strong>Baca 20 halaman buku</strong><small>Pengembangan diri <span>·</span> 30 Des, 20.00</small></span><span class="priority priority-low">Rendah</span><span class="task-date">30 Des</span><button class="more-button" type="button" aria-label="Opsi tugas" data-demo-action>···</button></div>
            <div class="task-row" data-search-item data-task-status="done"><button class="task-check checked" type="button" aria-label="Tugas selesai" data-demo-action><x-icon name="check" /></button><span class="task-main task-complete"><strong>Bayar tagihan listrik</strong><small>Rumah <span>·</span> Selesai hari ini</small></span><span class="priority priority-medium">Sedang</span><span class="task-date">Selesai</span><button class="more-button" type="button" aria-label="Opsi tugas" data-demo-action>···</button></div>
            <div class="task-row" data-search-item data-task-status="todo"><button class="task-check" type="button" aria-label="Tandai tugas selesai" data-demo-action></button><span class="task-main"><strong>Jadwalkan pemeriksaan kesehatan</strong><small>Pribadi <span>·</span> 2 Jan 2027</small></span><span class="priority priority-low">Rendah</span><span class="task-date">2 Jan</span><button class="more-button" type="button" aria-label="Opsi tugas" data-demo-action>···</button></div>
        </div>
        <div class="empty-filter" data-filter-empty hidden>Tidak ada tugas yang cocok dengan pencarian ini.</div>
        <div class="table-footer"><span>Menampilkan 6 dari 24 tugas</span><button class="text-link" type="button" data-demo-action>Lihat semua tugas →</button></div>
    </article>

    <div class="tip-banner"><span class="tip-icon" aria-hidden="true"><x-icon name="sparkles" /></span><span><strong>Pengingat kecil</strong> Memecah tugas besar menjadi langkah sederhana bisa membuatnya terasa lebih mudah dimulai.</span></div>
@endsection

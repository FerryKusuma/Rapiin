@extends('layouts.app')

@section('title', 'Kalender · Rapiin')

@section('content')
    <section class="page-header">
        <div><p class="eyebrow">JADWAL DAN KEGIATAN</p><h1>Kalender kegiatan</h1><p class="page-subtitle">Lihat rencana yang akan datang dan sisakan ruang untuk dirimu.</p></div>
        <button class="button button-primary" type="button" data-demo-action><span aria-hidden="true"><x-icon name="plus" /></span> Kegiatan baru</button>
    </section>

    <div class="calendar-toolbar"><div class="calendar-month"><button class="icon-button" type="button" aria-label="Bulan sebelumnya" data-demo-action>‹</button><h2>Desember 2026</h2><button class="icon-button" type="button" aria-label="Bulan berikutnya" data-demo-action>›</button><button class="filter-chip" type="button" data-demo-action>Hari ini</button></div><div class="calendar-views"><button class="view-button active" type="button">Bulan</button><button class="view-button" type="button" data-demo-action>Minggu</button><button class="view-button" type="button" data-demo-action>Hari</button></div></div>

    <section class="content-grid calendar-layout">
        <article class="panel calendar-panel">
            <div class="calendar-grid" role="grid" aria-label="Kalender Desember 2026">
                <div class="calendar-weekday">SEN</div><div class="calendar-weekday">SEL</div><div class="calendar-weekday">RAB</div><div class="calendar-weekday">KAM</div><div class="calendar-weekday">JUM</div><div class="calendar-weekday">SAB</div><div class="calendar-weekday">MIN</div>
                <div class="calendar-day muted"></div>
                <div class="calendar-day"><span>1</span></div><div class="calendar-day"><span>2</span></div><div class="calendar-day"><span>3</span></div><div class="calendar-day"><span>4</span></div><div class="calendar-day"><span>5</span></div><div class="calendar-day"><span>6</span></div>
                <div class="calendar-day"><span>7</span></div><div class="calendar-day"><span>8</span><i class="calendar-event event-blue">Rapat tim</i></div><div class="calendar-day"><span>9</span></div><div class="calendar-day"><span>10</span></div><div class="calendar-day"><span>11</span><i class="calendar-event event-green">Bayar tagihan</i></div><div class="calendar-day"><span>12</span></div><div class="calendar-day"><span>13</span></div>
                <div class="calendar-day"><span>14</span></div><div class="calendar-day"><span>15</span><i class="calendar-event event-amber">Belanja bulanan</i></div><div class="calendar-day"><span>16</span></div><div class="calendar-day"><span>17</span></div><div class="calendar-day"><span>18</span></div><div class="calendar-day"><span>19</span></div><div class="calendar-day"><span>20</span></div>
                <div class="calendar-day"><span>21</span><i class="calendar-event event-blue">Review proyek</i></div><div class="calendar-day"><span>22</span></div><div class="calendar-day"><span>23</span></div><div class="calendar-day"><span>24</span><i class="calendar-event event-violet">Makan bersama</i></div><div class="calendar-day"><span>25</span></div><div class="calendar-day"><span>26</span></div><div class="calendar-day"><span>27</span></div>
                <div class="calendar-day"><span>28</span></div><div class="calendar-day today"><span>29</span><i class="calendar-event event-green">Rapikan anggaran</i></div><div class="calendar-day"><span>30</span><i class="calendar-event event-amber">Belanja kebutuhan</i></div><div class="calendar-day"><span>31</span><i class="calendar-event event-violet">Malam tahun baru</i></div><div class="calendar-day muted"></div><div class="calendar-day muted"></div><div class="calendar-day muted"></div>
            </div>
            <div class="calendar-legend"><span><i class="legend-dot income-dot"></i>Pribadi</span><span><i class="legend-dot event-blue-dot"></i>Pekerjaan</span><span><i class="legend-dot event-amber-dot"></i>Pengingat</span></div>
        </article>
        <aside class="panel agenda-panel">
            <div class="panel-heading"><div><p class="eyebrow">SELASA, 29 DESEMBER</p><h2>Agenda hari ini</h2><p>2 kegiatan terjadwal</p></div></div>
            <div class="agenda-list">
                <div class="agenda-item"><time>09.00</time><span class="agenda-line agenda-green"></span><div><strong>Rapikan anggaran</strong><small>Ruang pribadi · 30 menit</small></div></div>
                <div class="agenda-item"><time>15.00</time><span class="agenda-line agenda-blue"></span><div><strong>Review proyek desain</strong><small>Online · 45 menit</small></div></div>
            </div>
            <div class="agenda-next"><span class="eyebrow">BERIKUTNYA</span><strong>Belanja kebutuhan dapur</strong><small>Besok, 30 Des · 10.00</small><a class="text-link" href="{{ route('tugas') }}">Lihat tugas <span aria-hidden="true">→</span></a></div>
            <button class="button button-secondary button-full" type="button" data-demo-action><x-icon name="plus" /> Tambah kegiatan</button>
        </aside>
    </section>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080A0B">
    <meta name="description" content="Rapiin membantu Anda menata keuangan, tugas, catatan, dan jadwal dalam satu tempat.">
    <title>Rapiin — Hidup lebih teratur</title>
    <link rel="stylesheet" href="{{ asset('css/rapiin-home.css') }}">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}" aria-label="Rapiin, halaman utama">
                <span class="brand-mark" aria-hidden="true">r</span>
                <span>rapiin</span>
            </a>
            <span class="header-note">Ruang untuk hidup yang lebih tertata</span>
        </header>

        <main>
            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-scene" aria-hidden="true"></div>
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> PERSONAL LIFE MANAGEMENT</p>
                    <h1 id="hero-title">Hidup lebih teratur, <span>semua dalam satu tempat.</span></h1>
                    <p class="hero-description">
                        Kelola keuangan, tugas, catatan, dan kebiasaan harian dalam satu ruang
                        yang membantu kamu tetap fokus pada hal penting.
                    </p>
                    <div class="hero-actions">
                        <a class="primary-link" href="{{ route('dashboard') }}">Mulai Sekarang</a>
                        <a class="secondary-link" href="#fitur">Pelajari Fitur</a>
                    </div>
                    <p class="hero-caption">Satu langkah kecil untuk hari yang lebih tertata.</p>
                </div>

                <aside class="preview-wrap" aria-label="Gambaran modul Rapiin">
                    <div class="preview-card">
                        <div class="preview-heading">
                            <div>
                                <span class="preview-kicker">SATU RUANG</span>
                                <h2>Yang penting, tertata.</h2>
                            </div>
                            <span class="preview-sparkle"><x-icon name="sparkles" /></span>
                        </div>
                        <ul class="module-list" aria-label="Modul utama">
                            <li class="module-item">
                                <span class="module-icon finance"><x-icon name="wallet" /></span>
                                <span><strong>Keuangan</strong><small>Pemasukan dan pengeluaran</small></span>
                                <x-icon name="chevron-right" class="module-arrow" />
                            </li>
                            <li class="module-item">
                                <span class="module-icon tasks"><x-icon name="tasks" /></span>
                                <span><strong>Tugas</strong><small>Fokus pada prioritasmu</small></span>
                                <x-icon name="chevron-right" class="module-arrow" />
                            </li>
                            <li class="module-item">
                                <span class="module-icon notes"><x-icon name="notes" /></span>
                                <span><strong>Catatan</strong><small>Simpan ide dan hal penting</small></span>
                                <x-icon name="chevron-right" class="module-arrow" />
                            </li>
                            <li class="module-item">
                                <span class="module-icon calendar"><x-icon name="calendar" /></span>
                                <span><strong>Kalender</strong><small>Rencanakan harimu</small></span>
                                <x-icon name="chevron-right" class="module-arrow" />
                            </li>
                            <li class="module-item">
                                <span class="module-icon goals"><x-icon name="target" /></span>
                                <span><strong>Goals</strong><small>Ubah target jadi langkah kecil</small></span>
                                <x-icon name="chevron-right" class="module-arrow" />
                            </li>
                            <li class="module-item">
                                <span class="module-icon habits"><x-icon name="flame" /></span>
                                <span><strong>Habits</strong><small>Bangun rutinitas yang konsisten</small></span>
                                <x-icon name="chevron-right" class="module-arrow" />
                            </li>
                        </ul>
                        <div class="preview-footer">
                            <span class="status-dot"></span>
                            <span>Semua dalam satu ruang</span>
                            <x-icon name="sparkles" class="footer-leaf" />
                        </div>
                    </div>
                    <div class="decor decor-one" aria-hidden="true"></div>
                    <div class="decor decor-two" aria-hidden="true"></div>
                </aside>
            </section>

            <section class="features" id="fitur" aria-labelledby="features-title">
                <p class="eyebrow">LEBIH RINGKAS, LEBIH JELAS</p>
                <h2 id="features-title">Satu langkah kecil menuju hari yang lebih rapi.</h2>
                <p>Tempatkan rencana dan hal pentingmu dalam satu ruang yang mudah dipahami.</p>
                <article class="feature-row" aria-labelledby="feature-focus-title">
                    <div class="feature-copy">
                        <span class="feature-icon"><x-icon name="target" /></span>
                        <h3 id="feature-focus-title">Fokus pada yang penting.</h3>
                        <p>Satukan tugas, jadwal, dan tujuan supaya langkah berikutnya terasa lebih jelas.</p>
                    </div>
                    <div class="feature-art feature-art-focus" aria-hidden="true">
                        <div class="focus-orbit"><span></span><i></i><b></b></div>
                        <div class="art-caption">SATU HARI, SATU LANGKAH</div>
                    </div>
                </article>
                <article class="feature-row feature-row-reverse" aria-labelledby="feature-progress-title">
                    <div class="feature-copy">
                        <span class="feature-icon"><x-icon name="chart" /></span>
                        <h3 id="feature-progress-title">Lihat progresmu dengan tenang.</h3>
                        <p>Kenali pola keuangan dan kebiasaanmu lewat ringkasan yang mudah dibaca.</p>
                    </div>
                    <div class="feature-art feature-art-progress" aria-hidden="true">
                        <div class="progress-art-card">
                            <span>PROGRES BULAN INI</span>
                            <strong>+18%</strong>
                            <i></i><i></i><i></i><i></i>
                            <i></i><i></i><i></i><i></i>
                        </div>
                    </div>
                </article>
            </section>
        </main>

        <footer class="site-footer">
            <span>© {{ date('Y') }} Rapiin</span>
            <span>Hidup lebih teratur, semua dalam satu tempat.</span>
        </footer>
    </div>
</body>
</html>

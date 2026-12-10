
@extends('layouts.app')

@section('title', "Sa'dan To'barana | Smart Tourism")

@push('styles')
    @vite('resources/css/tourism/a2.css')
@endpush

@section('content')
<div class="ui-low a2-page">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom b2-navbar">
        <div class="container">
            <a class="navbar-brand b2-navbar-brand" href="#home" aria-label="Sa'dan To'barana - Beranda">
                <span class="b2-navbar-logo-fallback" aria-hidden="true">S</span>
                <span class="b2-navbar-name">Sa'dan <strong>To'barana</strong></span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#a1Navbar"
                aria-controls="a1Navbar"
                aria-expanded="false"
                aria-label="Buka navigasi"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="a1Navbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#aktivitas">Aktivitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pengumuman">Pengumuman & Agenda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#ulasan">Ulasan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reservasi">Reservasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                    <li class="nav-item" style="background-color: #0a0a0a; border-radius: 5px;">
                        <a class="nav-link" href="https://forms.gle/mPgnjU3Gi8mA7zE67" 
                        style="color: #ffffff;" target="_blank">
                            Isi Kuesioner
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <section class="hero" id="home">
        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <span class="hero-badge">
                <span class="status-dot"></span>
                Explore the Beauty of Toraja
            </span>

            <h1>
                Temukan Keindahan<br>
                <span>Sa'dan To'barana</span>
            </h1>

            <p>
                Jelajahi pesona alam, kekayaan budaya, dan warisan tenun
                tradisional Toraja Utara dalam satu perjalanan yang berkesan.
            </p>

            <div class="hero-actions">
                <a href="#destinasi" class="btn btn-primary btn-lg rounded-pill px-4">
                    Mulai Eksplorasi
                </a>
                <a href="#budaya" class="btn btn-outline-light btn-lg rounded-pill px-4">
                    Kenali Budaya
                </a>
            </div>

            <div class="hero-stats">
                <div>
                    <strong>Alam</strong>
                    <span>Panorama memukau</span>
                </div>
                <div>
                    <strong>Budaya</strong>
                    <span>Warisan Toraja</span>
                </div>
                <div>
                    <strong>Tenun</strong>
                    <span>Karya tradisional</span>
                </div>
            </div>
        </div>

        <a href="#tentang" class="hero-scroll" aria-label="Gulir ke bawah">
            <span>Scroll to explore</span>
            <span class="scroll-line"></span>
        </a>
    </section>

    <section class="quick-section">
        <div class="container">
            <div class="quick-grid">
                <a href="#lokasi" class="quick-item">
                    <span class="quick-icon">⌖</span>
                    <span>
                        <strong>Peta</strong>
                        <small>Temukan Sa'dan To'barana</small>
                    </span>
                    <span class="quick-arrow">↗</span>
                </a>

                <a href="#budaya" class="quick-item">
                    <span class="quick-icon">◇</span>
                    <span>
                        <strong>Budaya & Sejarah</strong>
                        <small>Kenali warisan lokal</small>
                    </span>
                    <span class="quick-arrow">↗</span>
                </a>

                <a href="#tenun" class="quick-item">
                    <span class="quick-icon">▦</span>
                    <span>
                        <strong>Tenun Tradisional</strong>
                        <small>Jelajahi karya pengrajin</small>
                    </span>
                    <span class="quick-arrow">↗</span>
                </a>

                <a href="#aktivitas" class="quick-item">
                    <span class="quick-icon">✧</span>
                    <span>
                        <strong>Destinasi</strong>
                        <small>Kenali lokasi</small>
                    </span>
                    <span class="quick-arrow">↗</span>
                </a>
            </div>
        </div>
    </section>

    <section class="home-about-section section-padding" id="tentang">
        <div class="container">
            <div class="about-grid">
                <div class="about-image">
                    <img
                        src="{{ asset('images/sungai-low.jpeg') }}"
                        alt="Proses menenun kain tradisional To’barana"
                        loading="lazy"
                    >
                    <div class="about-image-label">
                        <span>
                            <small>Nature, Culture & Heritage</small>
                        </span>
                    </div>
                </div>

                <div class="about-content">
                    <span class="section-eyebrow">Tentang Destinasi</span>
                    <h2>Lebih dari Sekadar Perjalanan</h2>

                    <p>
                        Sa'dan To'barana merupakan kawasan yang dikenal dengan
                        kekayaan budaya dan tradisi tenun Toraja. Destinasi ini
                        menawarkan kesempatan untuk mengenal kehidupan lokal,
                        nilai budaya, serta keterampilan yang diwariskan
                        antargenerasi.
                    </p>

                    <p>
                        Melalui platform Smart Tourism ini, informasi destinasi,
                        budaya, tenun, dan aktivitas wisata dapat dijelajahi
                        dengan lebih mudah.
                    </p>

                    <a href="#destinasi" class="text-link">
                        Jelajahi destinasi
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="destination-section section-padding" id="destinasi">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Explore the Destination</span>
                    <h2>Jelajahi Destinasi</h2>
                    <p>
                        Kenali lokasi dan daya tarik wisata di kawasan
                        Sa'dan To'barana.
                    </p>
                </div>

                <span class="section-number">01 / DESTINATION</span>
            </div>

            <div class="destination-grid">
                <article class="destination-card destination-card-large">
                    <div class="destination-info">
                        <div>
                            <span class="card-category">DESTINASI</span>
                            <h3>Keindahan Alam Sa'dan To'barana</h3>
                            <p>
                                Nikmati suasana alam dan lanskap khas
                                kawasan Toraja Utara.
                            </p>
                        </div>
                        <span class="card-arrow">↗</span>
                    </div>
                </article>

                <article class="destination-card">
                    <div class="destination-info">
                        <div>
                            <span class="card-category">EKSPLORASI</span>
                            <h3>Lingkungan Sekitar</h3>
                            <p>Temukan suasana dan daya tarik lokal.</p>
                        </div>
                        <span class="card-arrow">↗</span>
                    </div>
                </article>

                <article class="destination-card">
                    <div class="destination-info">
                        <div>
                            <span class="card-category">PENGALAMAN</span>
                            <h3>Fasilitas Olahraga</h3>
                            <p>Rasakan berolahraga dengan udara sejuk alami dan keindahan alam</p>
                        </div>
                        <span class="card-arrow">↗</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="culture-section section-padding" id="budaya">
        <div class="container">
            <div class="culture-grid">
                <div class="culture-content">
                    <span class="section-eyebrow">Culture & Heritage</span>
                    <h2>Warisan Budaya yang Penuh Makna</h2>

                    <p>
                        Budaya Toraja tercermin melalui tradisi, nilai
                        kehidupan, seni, dan karya yang dijaga oleh masyarakat.
                        Mengenal budaya lokal menjadi bagian penting dari
                        pengalaman berwisata.
                    </p>

                    <div class="culture-points">
                        <div class="culture-point">
                            <span class="point-number">01</span>
                            <div>
                                <strong>Tradisi Lokal</strong>
                                <p>Mengenal nilai dan kebiasaan masyarakat.</p>
                            </div>
                        </div>

                        <div class="culture-point">
                            <span class="point-number">02</span>
                            <div>
                                <strong>Sejarah dan Identitas</strong>
                                <p>Memahami cerita di balik warisan budaya.</p>
                            </div>
                        </div>

                        <div class="culture-point">
                            <span class="point-number">03</span>
                            <div>
                                <strong>Pelestarian Budaya</strong>
                                <p>Menghargai warisan untuk generasi mendatang.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="weaving-section section-padding" id="tenun">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Traditional Craftsmanship</span>
                    <h2>Keindahan Tenun To'barana</h2>
                    <p>Kenali proses, motif, dan nilai budaya dalam kerajinan tenun tradisional.</p>
                </div>
                <span class="section-number">02 / HERITAGE</span>
            </div>

            <div class="weaving-grid">
                <div class="weaving-content">
                    <h3>Warisan dalam Setiap Helai</h3>
                    <p>
                        Tenun tradisional bukan hanya produk kerajinan, tetapi juga
                        bagian dari identitas dan pengetahuan lokal yang diwariskan
                        antargenerasi.
                    </p>

                    <div class="weaving-detail">
                        <div>
                            <span class="detail-symbol">✦</span>
                            <span><strong>Motif dan Makna</strong><small>Memahami nilai di balik pola kain.</small></span>
                        </div>
                        <div>
                            <span class="detail-symbol">✦</span>
                            <span><strong>Proses Pembuatan</strong><small>Mengenal keterampilan para pengrajin.</small></span>
                        </div>
                        <div>
                            <span class="detail-symbol">✦</span>
                            <span><strong>Pelestarian Tradisi</strong><small>Mendukung keberlanjutan kerajinan lokal.</small></span>
                        </div>
                    </div>

                    <a href="#pemesanan-tenun" class="btn btn-primary rounded-pill px-4">
                        Kenali Tenun
                    </a>
                </div>
            </div>

            <div class="weaving-order" id="pemesanan-tenun">
                <div class="weaving-order-heading">
                    <span class="section-eyebrow">Tenun Tradisional</span>
                    <h3>Bawa Pulang Cerita dari To'barana</h3>
                    <p>
                        Tertarik dengan kain tenun tradisional? Hubungi pengelola
                        untuk menanyakan motif, harga, dan ketersediaan produk.
                    </p>
                </div>

                <div class="weaving-order-card">
                    <div>
                        <span class="activity-label">KERAJINAN LOKAL</span>
                        <h4>Kain Tenun To'barana</h4>
                        <p>Kain tradisional yang merepresentasikan keterampilan dan warisan budaya masyarakat setempat.</p>
                    </div>
                    <a href="#contact" class="btn btn-primary rounded-pill px-4">
                        Tanya &amp; Pesan Tenun <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="activity-section section-padding" id="aktivitas">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Things to Experience</span>
                    <h2>Aktivitas Wisata</h2>
                    <p>
                        Temukan pengalaman yang dapat membantu kamu
                        mengenal lebih dekat destinasi dan budaya lokal.
                    </p>
                </div>
                <span class="section-number">03 / EXPERIENCE</span>
            </div>

            <div class="activity-grid">
                <article class="activity-card">
                    <div class="activity-icon">⌖</div>
                    <span class="activity-label">EXPLORE</span>
                    <h3>Jelajah Destinasi</h3>
                    <p>
                        Cari tahu lokasi dan karakteristik destinasi
                        sebelum memulai perjalanan.
                    </p>
                    <a href="#destinasi" class="text-link">
                        Lihat destinasi <span>→</span>
                    </a>
                </article>

                <article class="activity-card activity-card-featured">
                    <div class="activity-icon">◇</div>
                    <span class="activity-label">DISCOVER</span>
                    <h3>Kenali Budaya</h3>
                    <p>
                        Pelajari tradisi dan cerita yang membentuk
                        identitas masyarakat setempat.
                    </p>
                    <a href="#budaya" class="text-link">
                        Pelajari budaya <span>→</span>
                    </a>
                </article>

                <article class="activity-card">
                    <div class="activity-icon">▦</div>
                    <span class="activity-label">APPRECIATE</span>
                    <h3>Eksplorasi Tenun</h3>
                    <p>
                        Kenali kain tradisional serta keterampilan
                        yang menjaga warisan budaya.
                    </p>
                    <a href="#tenun" class="text-link">
                        Lihat tenun <span>→</span>
                    </a>
                </article>
            </div>

            <div class="river-monitor-wrap">
<div class="river-live-card" id="kondisi-sungai">
    <div class="river-live-heading">
        <div>
            <span class="section-eyebrow">River Condition Monitor</span>
            <h3>Kondisi Sungai Sa'dan</h3>
            <p>
                Pantau informasi kondisi air sungai sebelum
                merencanakan aktivitas arum jeram.
            </p>
        </div>

        <span class="river-live-badge">
            <span class="river-live-dot"></span>
            LIVE MONITOR
        </span>
                    </div>

                    <div class="river-live-content">
                        <div class="river-live-icon">〰</div>

                        <div class="river-live-info">
                            <span class="river-live-label">Status ketinggian air</span>
                            <h4 id="riverStatus">Data belum tersedia</h4>
                            <p id="riverDescription">
                                Status air naik atau surut akan ditampilkan
                                setelah sumber data live terhubung.
                            </p>
                        </div>
                    </div>

                    <div class="river-live-footer">
                        <span>
                            Pembaruan terakhir:
                            <strong id="riverUpdated">Belum tersedia</strong>
                        </span>
                        <span>Sumber: belum terhubung</span>
                    </div>

                    <p class="river-safety-note">
                        Periksa kondisi lapangan dan ikuti arahan petugas setempat.
                        Jangan melakukan aktivitas sungai jika kondisi tidak aman.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="events-section section-padding" id="pengumuman">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Informasi Wisata</span>
                    <h2>Pengumuman & Agenda Mendatang</h2>
                    <p>Temukan informasi dan agenda kegiatan yang dapat menjadi bagian dari kunjungan Anda ke Sa'dan To'barana.</p>
                </div>
                <span class="section-number">04 / AGENDA</span>
            </div>

            <div class="events-grid">
                <article class="event-card">
                    <div class="event-card-top">
                        <strong>Agenda Mendatang</strong>
                        <span class="event-status">Akan datang</span>
                    </div>
                    <h3>Kegiatan Budaya Lokal</h3>
                    <p>Informasi mengenai kegiatan budaya dan tradisi masyarakat yang dapat disaksikan oleh pengunjung.</p>
                    <p class="event-meta"><strong>Jadwal:</strong> Akan diumumkan oleh pengelola</p>
                </article>

                <article class="event-card">
                    <div class="event-card-top">
                        <strong>Pengumuman</strong>
                        <span class="event-status">Informasi</span>
                    </div>
                    <h3>Informasi Kunjungan Wisata</h3>
                    <p>Perhatikan informasi kunjungan dan lakukan konfirmasi kepada pengelola sebelum merencanakan aktivitas wisata.</p>
                    <p class="event-meta"><strong>Informasi:</strong> Hubungi pengelola</p>
                </article>

                <article class="event-card">
                    <div class="event-card-top">
                        <strong>Agenda Mendatang</strong>
                        <span class="event-status">Akan datang</span>
                    </div>
                    <h3>Pengenalan Tenun Tradisional</h3>
                    <p>Agenda pengenalan proses pembuatan dan keterampilan tenun tradisional masyarakat Sa'dan To'barana.</p>
                    <p class="event-meta"><strong>Jadwal:</strong> Akan diumumkan oleh pengelola</p>
                </article>
            </div>

            <p class="section-note">Informasi agenda pada halaman ini merupakan contoh tampilan purwarupa. Jadwal dan pengumuman resmi perlu diperbarui oleh pengelola.</p>
        </div>
    </section>

    <section class="reviews-section section-padding" id="ulasan">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Pengalaman Pengunjung</span>
                    <h2>Ulasan Pengunjung</h2>
                    <p>Bagikan kesan dan pengalaman Anda setelah mengunjungi kawasan Sa'dan To'barana.</p>
                </div>
                <span class="section-number">05 / ULASAN</span>
            </div>

            <div class="reviews-grid">
                <div class="reviews-information">
                    <h3>Suara dan Pengalaman Anda</h3>
                    <p>Ulasan pengunjung dapat menjadi informasi bagi calon wisatawan sekaligus masukan bagi pengelola untuk meningkatkan layanan wisata.</p>
                    <div class="review-empty">
                        <strong>Belum ada ulasan yang ditampilkan.</strong>
                        <p>Ulasan akan ditampilkan setelah fitur terhubung dengan sistem penyimpanan.</p>
                    </div>
                </div>

                <div class="review-form-card">
                    <h3>Tulis Ulasan</h3>
                    <form class="visitor-review-form" onsubmit="event.preventDefault(); document.getElementById('reviewPrototypeNotice').hidden = false;">
                        <label for="reviewName">Nama</label>
                        <input id="reviewName" name="name" type="text" placeholder="Masukkan nama Anda" required>

                        <label for="reviewRating">Penilaian</label>
                        <select id="reviewRating" name="rating" required>
                            <option value="">Pilih penilaian</option>
                            <option value="5">5 - Sangat baik</option>
                            <option value="4">4 - Baik</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Kurang</option>
                            <option value="1">1 - Sangat kurang</option>
                        </select>

                        <label for="reviewMessage">Ulasan</label>
                        <textarea id="reviewMessage" name="review" rows="4" placeholder="Tuliskan pengalaman kunjungan Anda" required></textarea>

                        <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                        <p class="review-prototype-notice" id="reviewPrototypeNotice" hidden>Terima kasih. Ini merupakan simulasi purwarupa; ulasan belum disimpan atau dikirim kepada pengelola.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="location-section section-padding" id="lokasi">
        <div class="container">
            <div class="location-card">
                <div class="location-content">
                    <span class="section-eyebrow">Find Your Way</span>
                    <h2>Rencanakan Kunjunganmu</h2>
                    <p>
                        Kenali lokasi destinasi sebelum berkunjung.
                        Gunakan peta untuk membantu menemukan kawasan
                        Sa'dan To'barana.
                    </p>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Sa%27dan+To%27barana+Toraja+Utara"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary rounded-pill px-4"
                    >
                        Buka Google Maps ↗
                    </a>
                </div>

                <div class="location-visual">
                    <div class="map-decoration map-decoration-one"></div>
                    <div class="map-decoration map-decoration-two"></div>
                    <div class="map-decoration map-decoration-three"></div>

                    <div class="map-pin">
                        <span>⌖</span>
                    </div>

                    <div class="map-label">
                        <span class="map-label-dot"></span>
                        <span>
                            <strong>Sa'dan To'barana</strong>
                            <small>Toraja Utara, Sulawesi Selatan</small>
                        </span>
                    </div>

                    <span class="map-coordinate">EXPLORE LOCAL DESTINATION</span>
                </div>
            </div>
        </div>
    </section>

<section class="reservation-section section-padding" id="reservasi">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-eyebrow">Plan Your Visit</span>
                <h2>Rencanakan Kunjunganmu</h2>
                <p>
                    Sampaikan rencana kunjungan agar pengelola dapat
                    menindaklanjuti permintaan reservasi.
                </p>
            </div>
        </div>

        <form class="reservation-form" action="#" method="get">
            <label for="visitorName">Nama lengkap</label>
            <input id="visitorName" name="nama"
                   type="text" placeholder="Masukkan nama"
                   required>

            <label for="visitDate">Tanggal kunjungan</label>
            <input id="visitDate" name="tanggal"
                   type="date" required>

            <label for="visitorCount">Jumlah pengunjung</label>
            <input id="visitorCount" name="jumlah"
                   type="number" min="1" placeholder="Contoh: 4"
                   required>

            <label for="visitActivity">Aktivitas yang diminati</label>
            <select id="visitActivity" name="aktivitas" required>
                <option value="">Pilih aktivitas</option>
                <option value="budaya">Wisata budaya</option>
                <option value="tenun">Pengalaman tenun</option>
                <option value="alam">Eksplorasi alam</option>
            </select>

            <button type="button" class="btn btn-primary rounded-pill">
                Ajukan Reservasi
            </button>

            <p>
                Form ini masih berupa prototype dan belum mengirim
                data reservasi ke pengelola.
            </p>
        </form>
    </div>
</section>

    <section class="contact-section section-padding" id="contact">
        <div class="container">
            <span class="section-eyebrow">Get in Touch</span>
            <h2>Hubungi Pengelola</h2>
            <p>
                Ingin bertanya tentang kunjungan, aktivitas wisata,
                atau pemesanan kain tenun? Hubungi pengelola untuk
                mendapatkan informasi lebih lanjut.
            </p>

            <div class="location-contact">
                <h3>Hubungi Kami</h3>

                    <div class="contact-item">
                        <i class="bx bx-phone"></i>
                        <div>
                            <span>+62 822-5139-3833</span>
                            <p>Nomor kontak pengelola</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="bx bx-envelope"></i>
                        <div>
                            <span>sadantobarana@gmail.com</span>
                            <p>Email pengelola destinasi</p>
                    </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <span class="cta-eyebrow">Your Journey Starts Here</span>
                <h2>Temukan Cerita di Setiap Perjalanan.</h2>
                <p>
                    Mulai jelajahi alam, budaya, dan kekayaan tenun
                    Sa'dan To'barana.
                </p>
                <a href="#destinasi" class="btn btn-light btn-lg rounded-pill px-4">
                    Jelajahi Sa'dan To'barana
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-main">
                <div class="footer-brand">
                    <a href="#home" class="footer-logo">
                        <span><strong> Sa'dan  To'barana</strong></span>
                    </a>

                    <p>
                        Platform informasi wisata untuk mengenal
                        destinasi, budaya, dan tenun tradisional
                        Sa'dan To'barana.
                    </p>
                </div>

                <div class="footer-links">
                    <strong>Jelajahi</strong>
                    <a href="#destinasi">Destinasi Wisata</a>
                    <a href="#budaya">Budaya & Sejarah</a>
                    <a href="#tenun">Tenun Tradisional</a>
                    <a href="#aktivitas">Aktivitas Wisata</a>
                    <a href="#pengumuman">Pengumuman & Agenda</a>
                    <a href="#ulasan">Ulasan Pengunjung</a>
                </div>

                <div class="footer-links">
                    <strong>Informasi</strong>
                    <a href="#tentang">Tentang Destinasi</a>
                    <a href="#lokasi">Lokasi</a>
                    <a href="#home">Kembali ke Atas ↑</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>
                    © {{ date('Y') }} Sa'dan To'barana Smart Tourism.
                </span>
                <span>Explore • Experience • Preserve</span>
            </div>
        </div>
    </footer>

</div>
@endsection

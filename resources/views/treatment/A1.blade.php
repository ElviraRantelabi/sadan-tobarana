
@extends('layouts.app')

@section('title', "Sa'dan To'barana | Smart Tourism")

@vite(['resources/css/tourism/a1.css'])
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

@section('content')
<div class="ui-high">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom a1-navbar">
        <div class="container">
            <a class="navbar-brand a1-navbar-brand" href="#home" aria-label="Sa'dan To'barana - Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="" class="a1-navbar-logo"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                <span class="a1-navbar-logo-fallback" aria-hidden="true">S</span>
                <span class="a1-navbar-name">Sa'dan <strong>To'barana</strong></span>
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
                    <li class="nav-item"><a class="nav-link" href="#pengumuman">Agenda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#ulasan">Ulasan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reservasi">Reservasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                    <li class="nav-item" style="background-color: #014325; border-radius: 5px;">
                        <a class="nav-link" href="https://docs.google.com/forms/d/e/1FAIpQLSfB4ke6L8XfBdjXx5GzoWJNHD2FGQCbCv3TMmuXiosCQAheIg/viewform" 
                        style="color: #ffffff;" target="_blank">
                            Isi Kuesioner
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <section class="hero" id="home"
        style="
            background-image:
                linear-gradient(
                    90deg,
                    rgba(15, 39, 29, 0.65) 0%,
                    rgba(15, 39, 29, 0.35) 55%,
                    rgba(15, 39, 29, 0.1) 100%
                ),
                url('{{ asset('images/image1-tongkonan-tobarana.png') }}');
            background-position: center, center 48%;
            background-size: cover, cover;
            background-repeat: no-repeat, no-repeat;
        ">

        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <span class="hero-badge">
                <span class="status-dot"></span>
                Jelajahi Keindahan Toraja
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
            <span>Gulir untuk menjelajahi</span>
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
                        src="{{ asset('images/proses-menenun.png') }}"
                        alt="Proses menenun kain tradisional To’barana"
                        loading="lazy"
                    >
                    <div class="about-image-label">
                        <span class="label-icon">✦</span>
                        <span>
                            <strong>Jelajahi Sa'dan</strong>
                            <small>Alam, Budaya & Warisan</small>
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
                    <span class="section-eyebrow">Jelajahi Destinasi</span>
                    <h2>Jelajahi Destinasi</h2>
                    <p>
                        Kenali lokasi dan daya tarik wisata di kawasan
                        Sa'dan To'barana.
                    </p>
                </div>
            </div>

            <div class="destination-grid">

                <article class="destination-card">
                    <div class="destination-image">

                        <div class="destination-slider" data-slider>

                            <img
                                src="{{ asset('images/image1-tongkonan-tobarana.png') }}"
                                alt="Tongkonan Sa'dan To'barana"
                                class="slide active"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/alam.png') }}"
                                alt="Pemandangan Tongkonan"
                                class="slide"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/arum-jeram.png') }}"
                                alt="Lingkungan wisata"
                                class="slide"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/budaya6.jpg') }}"
                                alt="Suasana sekitar destinasi"
                                class="slide"
                                loading="lazy"
                            >

                        </div>

                        <span class="image-tag">Alam</span>

                        <button
                            type="button"
                            class="slider-btn prev"
                            data-direction="-1"
                            aria-label="Foto sebelumnya"
                        >
                            &#10094;
                        </button>

                        <button
                            type="button"
                            class="slider-btn next"
                            data-direction="1"
                            aria-label="Foto berikutnya"
                        >
                            &#10095;
                        </button>

                        <div class="slider-indicators">
                            <span class="dot active" data-index="0"></span>
                            <span class="dot" data-index="1"></span>
                            <span class="dot" data-index="2"></span>
                            <span class="dot" data-index="3"></span>
                        </div>

                    </div>

                    <div class="destination-info">
                        <div>
                            <span class="card-category">EKSPLORASI</span>
                            <h3>Lingkungan Sekitar</h3>
                            <p>
                                Temukan suasana dan daya tarik lokal
                                di sekitar kawasan wisata.
                            </p>
                        </div>
                    </div>
                </article>

                <article class="destination-card">
                    <div class="destination-image">

                        <div class="destination-slider" data-slider>

                            <img
                                src="{{ asset('images/budaya8.jpg') }}"
                                alt="Tongkonan Sa'dan To'barana"
                                class="slide active"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/budaya14.jpg') }}"
                                alt="Pemandangan Tongkonan"
                                class="slide"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/budaya20.jpg') }}"
                                alt="Lingkungan wisata"
                                class="slide"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/arum-jeram.png') }}"
                                alt="Suasana sekitar destinasi"
                                class="slide"
                                loading="lazy"
                            >

                        </div>

                        <span class="image-tag">Wisata Lokal</span>

                        <button
                            type="button"
                            class="slider-btn prev"
                            data-direction="-1"
                            aria-label="Foto sebelumnya"
                        >
                            &#10094;
                        </button>

                        <button
                            type="button"
                            class="slider-btn next"
                            data-direction="1"
                            aria-label="Foto berikutnya"
                        >
                            &#10095;
                        </button>

                        <div class="slider-indicators">
                            <span class="dot active" data-index="0"></span>
                            <span class="dot" data-index="1"></span>
                            <span class="dot" data-index="2"></span>
                            <span class="dot" data-index="3"></span>
                        </div>

                    </div>

                    <div class="destination-info">
                        <div>
                            <span class="card-category">EKSPLORASI</span>
                            <h3>Wisata</h3>
                            <p>
                                Temukan daya tarik wisata.
                            </p>
                        </div>
                    </div>
                </article>

                <article class="destination-card">
                    <div class="destination-image">

                        <div class="destination-slider" data-slider>

                            <img
                                src="{{ asset('images/fasilitas-olahraga.png') }}"
                                alt="Tongkonan Sa'dan To'barana"
                                class="slide active"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/basket.png') }}"
                                alt="Pemandangan Tongkonan"
                                class="slide"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/volley.png') }}"
                                alt="Lingkungan wisata"
                                class="slide"
                                loading="lazy"
                            >

                            <img
                                src="{{ asset('images/padel.png') }}"
                                alt="Suasana sekitar destinasi"
                                class="slide"
                                loading="lazy"
                            >

                        </div>

                        <span class="image-tag">Fasilitas Olahraga</span>

                        <button
                            type="button"
                            class="slider-btn prev"
                            data-direction="-1"
                            aria-label="Foto sebelumnya"
                        >
                            &#10094;
                        </button>

                        <button
                            type="button"
                            class="slider-btn next"
                            data-direction="1"
                            aria-label="Foto berikutnya"
                        >
                            &#10095;
                        </button>

                        <div class="slider-indicators">
                            <span class="dot active" data-index="0"></span>
                            <span class="dot" data-index="1"></span>
                            <span class="dot" data-index="2"></span>
                            <span class="dot" data-index="3"></span>
                        </div>

                    </div>

                    <div class="destination-info">
                        <div>
                            <span class="card-category">EKSPLORASI</span>
                            <h3>Kegiatan Olahraga</h3>
                            <p>
                                Nikmati berolahraga dengan udara sejuk dan pemandangan indah.
                                Fasilitas : Basket, Sepak Bola Mini, Padel, Voli, Bulu Tangkis.
                            </p>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <section class="weaving-section section-padding" id="tenun">
        <div class="container">

            <div class="weaving-grid">
                <div class="weaving-content">

                    <span class="section-eyebrow">
                        Tenun & Warisan Budaya
                    </span>

                    <h2>Keindahan Tenun Sa’dan To’barana</h2>

                    <p>
                        Tenun Sa’dan To’barana merupakan salah satu warisan
                        budaya Toraja yang mencerminkan identitas, kreativitas,
                        dan nilai kehidupan masyarakat. Setiap helai kain
                        dihasilkan melalui keterampilan menenun yang diwariskan
                        secara turun-temurun.
                    </p>

                    <div class="weaving-points">

                        <div class="weaving-point">
                            <span class="point-number">01</span>
                            <div>
                                <strong>Proses Menenun</strong>
                                <p>
                                    Proses menenun tradisional adalah seni menjalin benang lungsin 
                                    (memanjang) dan benang pakan (melintang) 
                                    secara bergantian menggunakan alat tenun bukan mesin, 
                                    melewati tahap pewarnaan, penyusunan pola, 
                                    hingga perapatan benang menjadi selembar kain utuh.
                                </p>
                            </div>
                        </div>

                        <div class="weaving-point">
                            <span class="point-number">02</span>
                            <div>
                                <strong>Jenis Tenun</strong>
                                <p>
                                    Terdiri dari Paruki, Sarita, dan Paramba yang memiliki teknik pembuatan, 
                                    warna, serta fungsi berbeda, 
                                    mulai dari upacara adat Rambu Solo’, 
                                    perlengkapan ritual, hingga penopang ekonomi pengrajin lokal.
                                </p>
                            </div>
                        </div>

                        <div class="weaving-point">
                            <span class="point-number">03</span>
                            <div>
                                <strong>Warisan Pengrajin Lokal</strong>
                                <p>
                                    Mendukung para penenun lokal dalam
                                    menjaga tradisi serta melestarikan
                                    warisan budaya untuk generasi mendatang.
                                </p>
                            </div>
                        </div>

                        <a
                            href="#contact"
                            class="btn btn-primary rounded-pill px-4"
                        >
                            Pesan Kain Tenun <span aria-hidden="true">→</span>
                        </a>

                    </div>
                </div>

                <div class="weaving-image">

                    <div class="weaving-slider" data-slider>

                        <img
                            src="{{ asset('images/budaya26.jpg') }}"
                            alt="Kain tenun tradisional Sa’dan To’barana"
                            class="slide active"
                            loading="lazy"
                        >

                        <img
                            src="{{ asset('images/budaya13.jpg') }}"
                            alt="Proses menenun kain tradisional Sa’dan To’barana"
                            class="slide"
                            loading="lazy"
                        >

                        <img
                            src="{{ asset('images/proses-menenun.png') }}"
                            alt="Lingkungan budaya Sa’dan To’barana"
                            class="slide"
                            loading="lazy"
                        >

                        <img
                            src="{{ asset('images/budaya9.jpg') }}"
                            alt="Warisan budaya masyarakat Sa’dan To’barana"
                            class="slide"
                            loading="lazy"
                        >

                    </div>

                    <div class="weaving-image-caption">
                        <span>Weaving is our heritage</span>

                        <strong>
                            Ditenun dengan Tradisi, Dilestarikan dengan Kebanggaan
                        </strong>
                    </div>

                    <button
                        type="button"
                        class="weaving-slider-btn prev"
                        aria-label="Foto sebelumnya"
                    >
                        &#10094;
                    </button>

                    <button
                        type="button"
                        class="weaving-slider-btn next"
                        aria-label="Foto berikutnya"
                    >
                        &#10095;
                    </button>

                    <div class="weaving-slider-indicators">

                        <span class="dot active" data-index="0"></span>
                        <span class="dot" data-index="1"></span>
                        <span class="dot" data-index="2"></span>
                        <span class="dot" data-index="3"></span>

                    </div>

                </div>

            </div>
        </div>
    </section>

<section class="culture-section section-padding" id="budaya">

    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">Warisan Budaya</span>
                <h2>Warisan Budaya Sa'dan To'barana</h2>
                <p>
                    Mengenal tradisi, nilai kehidupan, dan warisan budaya
                    yang menjadi identitas masyarakat Sa'dan To'barana.
                </p>
            </div>
        </div>

    </div>

    <div class="culture-carousel" data-slider>

        <div class="culture-slide slide active">

            <img
                src="{{ asset('images/budaya2.jpg') }}"
                alt="Tradisi adat masyarakat Sa'dan To'barana"
                loading="lazy"
            >

            <div class="culture-overlay"></div>

            <div class="culture-caption">
                <span class="culture-label">01 / TRADISI</span>

                <h3>Tradisi Adat yang Tetap Terjaga</h3>

                <p>
                    Masyarakat Sa'dan To'barana memiliki tradisi adat
                    yang diwariskan secara turun-temurun. Berbagai
                    upacara adat menjadi bagian penting dalam kehidupan
                    sosial dan budaya masyarakat Toraja.
                </p>
            </div>

        </div>

        <div class="culture-slide slide">

            <img
                src="{{ asset('images/budaya30.jpg') }}"
                alt="Rumah adat Tongkonan Toraja"
                loading="lazy"
            >

            <div class="culture-overlay"></div>

            <div class="culture-caption">
                <span class="culture-label">02 / ARSITEKTUR</span>

                <h3>Tongkonan, Simbol Identitas Budaya</h3>

                <p>
                    Tongkonan merupakan rumah adat masyarakat Toraja
                    yang melambangkan hubungan kekeluargaan, status
                    sosial, serta nilai kehidupan yang diwariskan
                    dari generasi ke generasi.
                </p>
            </div>

        </div>

        <div class="culture-slide slide">

            <img
                src="{{ asset('images/budaya27.jpg') }}"
                alt="Aktivitas budaya masyarakat Toraja"
                loading="lazy"
            >

            <div class="culture-overlay"></div>

            <div class="culture-caption">
                <span class="culture-label">03 / NILAI BUDAYA</span>

                <h3>Gotong Royong dan Kebersamaan</h3>

                <p>
                    Nilai kebersamaan dan gotong royong tercermin
                    dalam kehidupan masyarakat Sa'dan To'barana.
                    Semangat kekeluargaan menjadi bagian penting
                    dalam menjaga hubungan sosial dan kelestarian
                    budaya setempat.
                </p>
            </div>

        </div>

        <div class="culture-slide slide">

            <img
                src="{{ asset('images/arum-jeram.png') }}"
                alt="Aktivitas budaya masyarakat Toraja"
                loading="lazy"
            >

            <div class="culture-overlay"></div>

            <div class="culture-caption">
                <span class="culture-label">04 / ALAM</span>

                <h3>Keindahan Sungai Sa'dan</h3>

                <p>
                    Sungai Sa’dan mengalir membelah alam Toraja, menghadirkan keindahan panorama 
                    alam sekaligus menjadi bagian penting dari kehidupan masyarakat setempat.
                </p>
            </div>

        </div>
        <button
            type="button"
            class="culture-slider-btn prev"
            aria-label="Slide sebelumnya"
        >
            &#10094;
        </button>
        <button
            type="button"
            class="culture-slider-btn next"
            aria-label="Slide berikutnya"
        >
            &#10095;
        </button>
        <div class="culture-indicators">
            <span class="dot active" data-index="0"></span>
            <span class="dot" data-index="1"></span>
            <span class="dot" data-index="2"></span>
        </div>

    </div>

</section>

    <section class="activity-section section-padding" id="aktivitas">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Pengalaman Wisata</span>
                    <h2>Aktivitas Wisata</h2>
                    <p>
                        Temukan pengalaman yang dapat membantu kamu
                        mengenal lebih dekat destinasi dan budaya lokal.
                    </p>
                </div>
                <span class="section-number">03 / PENGALAMAN</span>
            </div>

            <div class="activity-grid">
                <article class="activity-card">
                    <div class="activity-icon">◇</div>
                    <h3>Menenun</h3>
                    <p>
                        Belajar menenun secara langsung untuk mengenal 
                        teknik, proses, dan nilai budaya dalam setiap helai kain tradisional Toraja.
                    </p>
                    <a href="#tenun" class="text-link">
                        Tentang Tenun <span>→</span>
                    </a>
                </article>

                <article class="activity-card activity-card-featured">
                    <div class="activity-icon">⌖</div>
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
                    <h3>Arung Jeram</h3>
                    <p>
                        Nikmati sensasi menyusuri derasnya aliran sungai dengan arus menantang 
                        yang menghadirkan pengalaman petualangan seru di tengah keindahan alam.
                    </p>
                    <a href="#kondisi-sungai" class="text-link">
                        Lihat Kondisi Sungai <span>→</span>
                    </a>
                </article>
            </div>

            <div class="river-monitor-wrap">
<div class="river-live-card" id="kondisi-sungai">
    <div class="river-live-heading">
        <div>
            <span class="section-eyebrow">Pemantauan Kondisi Sungai</span>
            <h3>Kondisi Sungai Sa'dan</h3>
            <p>
                Pantau informasi kondisi air sungai sebelum
                merencanakan aktivitas arum jeram.
            </p>
        </div>

        <span class="river-live-badge">
            <span class="river-live-dot"></span>
            PEMANTAUAN LANGSUNG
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
                        <span>Sumber: belum tersedia</span>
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
                    <span class="section-eyebrow">Berita & Agenda Mendatang</span>
                    <h2>Pengumuman & Agenda Mendatang</h2>
                    <p>Ikuti informasi terbaru dan agenda kegiatan yang akan diselenggarakan di kawasan Sa'dan To'barana.</p>
                </div>
                <span class="section-number">04 / AGENDA KEGIATAN</span>
            </div>

            <div class="events-grid">
                <article class="event-card">
                    <div class="event-card-top">
                        <span class="event-type"><i class="bx bx-calendar-event"></i> Agenda Mendatang</span>
                        <span class="event-status">Akan datang</span>
                    </div>
                    <div class="event-card-icon"><i class="bx bx-calendar-star"></i></div>
                    <h3>Agenda Kegiatan Budaya</h3>
                    <p>Informasi kegiatan budaya dan tradisi lokal yang dapat menjadi bagian dari pengalaman kunjungan wisata.</p>
                    <div class="event-meta"><i class="bx bx-time-five"></i><span>Jadwal akan diumumkan</span></div>
                </article>

                <article class="event-card">
                    <div class="event-card-top">
                        <span class="event-type"><i class="bx bx-bell"></i> Pengumuman</span>
                        <span class="event-status event-status-info">Informasi</span>
                    </div>
                    <div class="event-card-icon"><i class="bx bx-info-circle"></i></div>
                    <h3>Informasi Kunjungan</h3>
                    <p>Periksa informasi kunjungan dan konfirmasi kepada pengelola sebelum merencanakan aktivitas wisata.</p>
                    <div class="event-meta"><i class="bx bx-message-square-detail"></i><span>Hubungi pengelola untuk informasi lebih lanjut</span></div>
                </article>

                <article class="event-card">
                    <div class="event-card-top">
                        <span class="event-type"><i class="bx bx-calendar"></i> Agenda Mendatang</span>
                        <span class="event-status">Akan datang</span>
                    </div>
                    <div class="event-card-icon"><i class="bx bx-collection"></i></div>
                    <h3>Aktivitas Tenun Tradisional</h3>
                    <p>Informasi agenda pengenalan proses dan keterampilan tenun tradisional masyarakat Sa'dan To'barana.</p>
                    <div class="event-meta"><i class="bx bx-time-five"></i><span>Jadwal akan diumumkan</span></div>
                </article>
            </div>
            <p class="events-note"><i class="bx bx-info-circle"></i> Agenda pada halaman ini merupakan informasi dalam tampilan purwarupa. Jadwal dan pengumuman resmi perlu diperbarui oleh pengelola.</p>
        </div>
    </section>

    <section class="reviews-section section-padding" id="ulasan">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Ulasan Pengunjung</span>
                    <h2>Ulasan Pengunjung</h2>
                    <p>Bagikan kesan dan pengalaman setelah mengunjungi kawasan Sa'dan To'barana.</p>
                </div>
                <span class="section-number">05 / SUARA ANDA</span>
            </div>

            <div class="reviews-layout">
                <div class="reviews-intro">
                    <div class="reviews-quote-icon"><i class="bx bxs-quote-alt-left"></i></div>
                    <h3>Ceritakan Pengalaman Anda</h3>
                    <p>Ulasan pengunjung dapat membantu calon wisatawan memperoleh gambaran pengalaman berkunjung serta menjadi masukan bagi pengelola destinasi.</p>
                    <div class="reviews-empty-state">
                        <i class="bx bx-message-rounded-dots"></i>
                        <div><strong>Belum ada ulasan yang ditampilkan</strong><span>Ulasan pengunjung akan ditampilkan setelah fitur terhubung dengan sistem penyimpanan.</span></div>
                    </div>
                </div>

                <div class="review-form-card">
                    <h3>Tulis Ulasan</h3>
                    <p class="review-form-subtitle">Ceritakan pengalaman kunjungan Anda.</p>
                    <form class="visitor-review-form" onsubmit="event.preventDefault(); document.getElementById('reviewPrototypeNotice').hidden = false;">
                        <label for="reviewName">Nama</label>
                        <input id="reviewName" name="name" type="text" placeholder="Masukkan nama Anda" required>

                        <label>Penilaian</label>
                        <div class="review-rating" role="group" aria-label="Pilih penilaian">
                            <input type="radio" id="rating5" name="rating" value="5" required><label for="rating5" aria-label="5 bintang">★</label>
                            <input type="radio" id="rating4" name="rating" value="4"><label for="rating4" aria-label="4 bintang">★</label>
                            <input type="radio" id="rating3" name="rating" value="3"><label for="rating3" aria-label="3 bintang">★</label>
                            <input type="radio" id="rating2" name="rating" value="2"><label for="rating2" aria-label="2 bintang">★</label>
                            <input type="radio" id="rating1" name="rating" value="1"><label for="rating1" aria-label="1 bintang">★</label>
                        </div>

                        <label for="reviewMessage">Ulasan</label>
                        <textarea id="reviewMessage" name="review" rows="4" placeholder="Bagaimana pengalaman kunjungan Anda?" required></textarea>
                        <button type="submit" class="btn btn-primary rounded-pill">Kirim Ulasan <i class="bx bx-send"></i></button>
                        <p class="review-prototype-notice" id="reviewPrototypeNotice" hidden><i class="bx bx-info-circle"></i> Terima kasih. Ini merupakan simulasi tampilan; ulasan belum disimpan atau dikirim kepada pengelola.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="location-section section-padding" id="lokasi">
        <div class="container">
            <div class="location-card">
                <div class="location-content">
                    <span class="section-eyebrow">Temukan Lokasi</span>
                    <h2>Temukan Sa'dan To'barana</h2>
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
                        Buka Peta Google 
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

                    <span class="map-coordinate">JELAJAHI DESTINASI LOKAL</span>
                </div>
            </div>
        </div>
    </section>

    <section class="reservation-section section-padding" id="reservasi">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Rencanakan Kunjungan</span>
                    <h2>Rencanakan Kunjungan Anda</h2>
                    <p>
                        Sampaikan rencana kunjungan agar pengelola dapat
                        menindaklanjuti permintaan reservasi.
                    </p>
                </div>
            </div>

            <form class="reservation-form" action="#" method="get">
                <label for="visitorName">Nama lengkap</label>
                <input id="visitorName" name="nama"
                    type="text" placeholder="Masukkan nama Anda"
                    required>

                <label for="visitDate">Tanggal kunjungan</label>
                <input id="visitDate" name="tanggal"
                    type="date" required>

                <label for="visitorCount">Jumlah pengunjung</label>
                <input id="visitorCount" name="jumlah"
                    type="number" min="1" placeholder="Contoh: 4 orang"
                    required>

                <label for="visitActivity">Aktivitas yang ingin dilakukan</label>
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
                    Formulir ini masih berupa purwarupa dan belum mengirimkan
                    data reservasi kepada pengelola.
                </p>
            </form>
        </div>
    </section>

    <section class="contact-section section-padding" id="contact">
        <div class="container">
            <span class="section-eyebrow">Hubungi Kami</span>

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
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <span class="cta-eyebrow">Perjalanan Anda Dimulai di Sini</span>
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
                    <a href="#pengumuman">Pengumuman & Event</a>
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
                <span>Jelajahi • Rasakan • Lestarikan</span>
            </div>
        </div>
    </footer>

</div>


<script>
document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll("[data-slider]").forEach((slider) => {

        const container = slider.closest(
            ".destination-image, " +
            ".weaving-image, " +
            ".culture-carousel"
        );

        if (!container) return;

        const slides = slider.querySelectorAll(".slide");

        // SLIDER INDICATORS
        const dots = container.querySelectorAll(
            ".slider-indicators .dot, " +
            ".weaving-slider-indicators .dot, " +
            ".culture-indicators .dot"
        );

        // PREVIOUS BUTTON
        const prevButton = container.querySelector(
            ".slider-btn.prev, " +
            ".weaving-slider-btn.prev, " +
            ".culture-slider-btn.prev"
        );

        // NEXT BUTTON
        const nextButton = container.querySelector(
            ".slider-btn.next, " +
            ".weaving-slider-btn.next, " +
            ".culture-slider-btn.next"
        );

        if (slides.length === 0) return;

        let currentIndex = 0;
        function showSlide(index) {

            currentIndex = (index + slides.length) % slides.length;

            // UPDATE SLIDES
            slides.forEach((slide, i) => {
                slide.classList.toggle(
                    "active",
                    i === currentIndex
                );
            });

            // UPDATE INDICATORS
            dots.forEach((dot, i) => {
                dot.classList.toggle(
                    "active",
                    i === currentIndex
                );
            });

        }

        prevButton?.addEventListener("click", () => {
            showSlide(currentIndex - 1);
        });

        nextButton?.addEventListener("click", () => {
            showSlide(currentIndex + 1);
        });

        dots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                showSlide(index);
            });
        });
        showSlide(0);

    });

});
</script>
@endsection


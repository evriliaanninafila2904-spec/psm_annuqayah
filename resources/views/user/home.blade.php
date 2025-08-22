@extends('user.layout.app')

@section('title', 'Ukm-PSM | Home')

@section('content')

<div class="preloader" id="preloader">
    <div class="loader">
        <div class="line-scale">
        </div>
    </div>
</div>
<section class="py-0">
    <style>
        /* Overlay container */
        .hero-overlay {
            background: rgba(255, 255, 255, 0.623);
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-left: 6px solid #b000b3;
            /* garis aksen biru */
        }

        /* Judul */
        .hero-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0056b3;
            /* biru profesional */
            letter-spacing: 1px;
        }

        /* Teks deskripsi */
        .hero-text {
            font-size: 1.25rem;
            line-height: 1.75;
            color: #000000;
            margin-top: 1rem;
        }

        /* Navigasi slider */
        .swiper-button-prev,
        .swiper-button-next {
            background: linear-gradient(135deg, #0056b3, #003f7d);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .swiper-button-prev:hover,
        .swiper-button-next:hover {
            background: linear-gradient(135deg, #ffb703, #ff9800);
            transform: scale(1.1);
        }

        .swiper-button-prev span,
        .swiper-button-next span {
            color: #fff;
            font-size: 1.3rem;
        }

        /* Background image style */
        .bg-holder {
            background-size: cover;
            background-position: center;
        }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.8rem;
            }

            .hero-text {
                font-size: 1.05rem;
            }

            .hero-overlay {
                padding: 1.5rem;
            }
        }
    </style>

    <div class="swiper theme-slider min-vh-100"
        data-swiper='{"loop":true,"allowTouchMove":false,"autoplay":{"delay":5000},"effect":"fade","speed":800}'>
        <div class="swiper-wrapper">

            {{-- Slide 1 --}}
            <div class="swiper-slide">
                <div class="bg-holder" style="background-image: url('{{ asset('user/assets/img/002.jpg') }}')"></div>
                <div class="container">
                    <div class="row min-vh-100 align-items-center">
                        <div class="col-sm-8 col-lg-7 hero-overlay">
                            <h6 class="hero-title">UKMPS UNIVERSITAS ANNUQAYAH</h6>
                            <p class="hero-text">
                                Organisasi Intra kampus ini berfungsi sebagai wadah pengembangan potensi dan kreatifitas
                                mahasiswa dalam olah vocal, arancement, dan koor
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="swiper-slide">
                <div class="bg-holder" style="background-image: url('{{ asset('user/assets/img/02.jpeg') }}')"></div>
                <div class="container">
                    <div class="row min-vh-100 align-items-center">
                        <div class="col-sm-8 col-lg-7 hero-overlay">
                            <h6 class="hero-title">UKMPS UNIVERSITAS ANNUQAYAH</h6>
                            <p class="hero-text">
                                Organisasi Intra kampus ini berfungsi sebagai wadah pengembangan potensi dan kreatifitas
                                mahasiswa dalam olah vocal, arancement, dan koor
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 3 --}}
            <div class="swiper-slide">
                <div class="bg-holder" style="background-image: url('{{ asset('user/assets/img/0101.jpg') }}')">
                </div>
                <div class="container">
                    <div class="row min-vh-100 align-items-center">
                        <div class="col-sm-8 col-lg-7 hero-overlay">
                            <h6 class="hero-title">UKMPS UNIVERSITAS ANNUQAYAH</h6>
                            <p class="hero-text">
                                Organisasi Intra kampus ini berfungsi sebagai wadah pengembangan potensi dan kreatifitas
                                mahasiswa dalam olah vocal, arancement, dan koor
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Navigation --}}
        <div class="swiper-nav">
            <div class="swiper-button-prev"><span class="fas fa-chevron-left"></span></div>
            <div class="swiper-button-next"><span class="fas fa-chevron-right"></span></div>
        </div>
    </div>
</section>


<section class="bg-white text-center">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-10 col-md-6">
                <h3 class="fs-2 fs-lg-3">
                    Selamat Datang, UKM Paduan Suara UNIVERSITAS ANNUQAYAH
                </h3>
                <p class="px-lg-4 mt-3">
                    Paduan Suara Mahasiswa (PSM) Putih Almamater UNIVERSITAS ANNUQAYAH merupakan salah satu Unit
                    Kegiatan
                    Mahasiswa (UKM) yang bergerak dalam seni tarik suara. Organisasi
                    Intra kampus ini berfungsi sebagai wadah pengembangan potensi
                    dan kreatifitas
                </p>
                <hr class="short"
                    data-zanim-xs='{"from":{"opacity":0,"width":0},"to":{"opacity":1,"width":"4.20873rem"},"duration":0.8}'
                    data-zanim-trigger="scroll" />
            </div>
        </div>
        <div class="row mt-4 mt-md-5">
            <style>
                /* Card container */
                .division-card {
                    background: #fff;
                    border-radius: 15px;
                    padding: 2rem 1.5rem;
                    text-align: center;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                    transition: all 0.3s ease;
                    cursor: pointer;
                }

                /* Hover effect */
                .division-card:hover {
                    transform: translateY(-8px) scale(1.03);
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                }

                /* Icon circle */
                .division-icon {
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #0056b3, #007bff);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    font-size: 2rem;
                    color: #fff;
                    margin: 0 auto 1rem;
                    transition: all 0.3s ease;
                }

                /* Icon hover */
                .division-card:hover .division-icon {
                    background: linear-gradient(135deg, #ffb703, #ff9800);
                    transform: rotate(10deg) scale(1.1);
                }

                /* Title */
                .division-title {
                    font-size: 1.25rem;
                    font-weight: 700;
                    color: #333;
                    margin-top: 1rem;
                }

                /* Description */
                .division-desc {
                    font-size: 0.95rem;
                    color: #666;
                    line-height: 1.6;
                    margin-top: 0.75rem;
                }

                /* Responsive */
                @media (max-width: 768px) {
                    .division-card {
                        padding: 1.5rem;
                    }

                    .division-icon {
                        width: 70px;
                        height: 70px;
                        font-size: 1.7rem;
                    }
                }
            </style>

            <div class="col-sm-8 col-lg-4 mt-3" data-zanim-timeline data-zanim-trigger="scroll">
                <div class="division-card">
                    <div class="division-icon"><span class="far fa-chart-bar"></span></div>
                    <h5 class="division-title">Devisi Kaderisasi</h5>
                    <p class="division-desc">
                        proses pembinaan dan pengembangan anggota Unit Kegiatan Mahasiswa (UKM) Paduan Suara Universitas Annuqayah.
                    </p>
                </div>
            </div>

            <div class="col-sm-8 col-lg-4 mt-3" data-zanim-timeline data-zanim-trigger="scroll">
                <div class="division-card">
                    <div class="division-icon"><span class="far fa-bell"></span></div>
                    <h5 class="division-title">Dev. Publikasi Dan Dokumentasi</h5>
                    <p class="division-desc">
                        Mengkomunikasikan dan mendokumentasikan semua kegiatan organisasi di UKM Paduan Suara Annuqayah, baik dalam bentuk foto maupun video, serta merangkumnya menjadi laporan visual.
                    </p>
                </div>
            </div>

            <div class="col-sm-8 col-lg-4 mt-3" data-zanim-timeline data-zanim-trigger="scroll">
                <div class="division-card">
                    <div class="division-icon"><span class="far fa-lightbulb"></span></div>
                    <h5 class="division-title">Devisi Pelatihan</h5>
                    <p class="division-desc">
                        bertanggung jawab untuk merencanakan, melaksanakan, dan mengevaluasi program pelatihan bagi anggota UKM.
                    </p>
                </div>
            </div>
        </div>

    </div>
    <!-- end of .container-->
</section>

<section class="visi-misi-section">
    <style>
        .visi-misi-section {
            background-color: #f8f9fa;
            padding: 60px 0;
        }

        .visi-misi-section h3 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #222;
            margin-bottom: 10px;
        }

        .visi-misi-section h5 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0056b3;
        }

        .visi-misi-section p {
            font-size: 1rem;
            color: #555;
            line-height: 1.8;
        }

        /* Image with overlay */
        .visi-misi-img {
            position: relative;
            background-size: cover;
            background-position: center;
            height: 300px;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.4s ease;
        }

        .visi-misi-img::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            transition: background 0.3s ease;
        }

        .visi-misi-img:hover {
            transform: scale(1.03);
        }

        /* Card content */
        .visi-misi-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.8s ease both;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .visi-misi-img {
                height: 200px;
            }
        }
    </style>

    <div class="container text-center mb-5">
        <h3>Visi dan Misi UKM Paduan Suara UNIVERSITAS ANNUQAYAH</h3>
        <hr style="width:80px; border: 2px solid #0056b3; margin: 0 auto;">
    </div>

    <!-- Visi -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-3 mb-lg-0">
            <div class="visi-misi-img" style="background-image:url('{{ asset('user/assets/img/6.jpg') }}')"></div>
        </div>
        <div class="col-lg-6">
            <div class="visi-misi-card">
                <h5>Visi</h5>
                <p>
                    Mewujudkan paduan suara yang berkualitas tinggi, berperan aktif dalam pengembangan seni vokal,
                    serta menjadi wadah pembinaan mahasiswa dalam bidang musik dan organisasi.
                </p>
            </div>
        </div>
    </div>

    <!-- Misi -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 order-lg-2 mb-3 mb-lg-0">
            <div class="visi-misi-img" style="background-image:url('{{ asset('user/assets/img/7.jpg') }}')"></div>
        </div>
        <div class="col-lg-6 order-lg-1">
            <div class="visi-misi-card">
                <h5>Misi</h5>
                <p>
                    Mengadakan pelatihan rutin, membangun rasa kekeluargaan, mengembangkan kreativitas anggota, dan
                    memperluas jaringan kerjasama dengan pihak internal maupun eksternal kampus.
                </p>
            </div>
        </div>
    </div>

    <!-- Tujuan -->
    <div class="row align-items-center">
        <div class="col-lg-6 mb-3 mb-lg-0">
            <div class="visi-misi-img" style="background-image:url('{{ asset('user/assets/img/8.jpg') }}')"></div>
        </div>
        <div class="col-lg-6">
            <div class="visi-misi-card">
                <h5>Tujuan</h5>
                <p>
                    Menjadi organisasi yang mampu memberikan kontribusi nyata dalam dunia seni vokal dan berperan aktif
                    dalam memperkenalkan budaya kampus melalui penampilan paduan suara di berbagai event.
                </p>
            </div>
        </div>
    </div>
</section>



<!-- ============================================-->
<!-- <section> begin ============================-->
<section class="struktur-organisasi">
    <style>
        .struktur-organisasi {
            background-color: #f8f9fa;
            padding: 60px 0;
        }

        .struktur-organisasi h3 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #222;
            margin-bottom: 40px;
        }

        /* Card Ketua */
        .ketua-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            display: inline-block;
        }

        .ketua-card:hover {
            transform: translateY(-5px);
        }

        .ketua-card img {
            border-radius: 50%;
            object-fit: cover;
            width: 160px;
            height: 160px;
            border: 4px solid #0056b3;
            transition: transform 0.3s ease;
        }

        .ketua-card img:hover {
            transform: scale(1.05);
        }

        /* Anggota Cards */
        .anggota-card {
            background: #fff;
            border-radius: 12px;
            text-align: center;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .anggota-card:hover {
            transform: translateY(-5px);
        }

        .anggota-card img {
            border-radius: 50%;
            object-fit: cover;
            width: 120px;
            height: 120px;
            border: 3px solid #ddd;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .anggota-card img:hover {
            transform: scale(1.05);
        }

        .anggota-card h5 {
            font-weight: 700;
            color: #333;
        }

        .anggota-card p {
            margin: 0;
            font-size: 0.95rem;
            color: #666;
        }
    </style>

    <div class="container">
        <h3 class="text-center">Struktur Organisasi UKM Paduan Suara</h3>

        <!-- Ketua -->
        <div class="text-center mb-5">
            @if (!empty($ketua))
            <div class="ketua-card">
                <img src="{{ asset($ketua->gambar) }}" alt="Ketua">
                <h4 class="mt-3">{{ $ketua->nama }}</h4>
                <p class="text-primary fw-semibold">{{ $ketua->devisi->nama_devisi }}</p>
            </div>
            @endif
        </div>

        <!-- Anggota -->
        @if (!empty($struktur) && $struktur->count())
        <div class="row justify-content-center">
            @foreach ($struktur as $item)
            <div class="col-md-4 col-lg-3">
                <div class="anggota-card">
                    <img src="{{ asset($item->gambar) }}" alt="Foto">
                    <h5>{{ $item->nama }}</h5>
                    <p>{{ $item->status ?? '-' }}</p>
                    <p class="text-primary fw-semibold">{{ $item->devisi->nama_devisi ?? '-' }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>


<!-- <section> close ============================-->
<!-- ============================================-->

<!-- ============================================-->
<!-- <section> begin ============================-->
<section>
    <div class="bg-holder overlay overlay-elixir"
        style="background-image: url({{ asset('user/assets/img/slide.jpg)') }}"></div>
    <!--/.bg-holder-->
    <div class="container">
        <div class="d-flex">
            <span class="me-3">
                <img src="{{ asset('user/assets/img/checkmark.png') }}" alt="checkmark"
                    style="width: 55px" /></span>
            <div class="flex-1">
                <h2 class="text-warning fs-3 fs-lg-4">
                    UKM Paduan Suara,<br /><span class="text-white">Universitas Annuqayah.</span>
                </h2>
                <div class="row mt-4 pe-lg-10">
                    <div class="overflow-hidden col-md-3" data-zanim-timeline="{}" data-zanim-trigger="scroll">
                        <div class="fs-3 fs-lg-4 mb-0 fw-bold text-white mt-lg-5 mt-3 lh-xs"
                            data-zanim-xs='{"delay":0.1}' data-countup='{"endValue":30}'>
                            30
                        </div>
                        <h6 class="fs-0 text-white" data-zanim-xs='{"delay":0.2}'>
                            Anggota
                        </h6>
                    </div>
                    <div class="overflow-hidden col col-lg-3" data-zanim-timeline="{}" data-zanim-trigger="scroll">
                        <div class="fs-3 fs-lg-4 mb-0 fw-bold text-white mt-lg-5 mt-3 lh-xs"
                            data-zanim-xs='{"delay":0.1}' data-countup='{"endValue":50}'>
                            50
                        </div>
                        <h6 class="fs-0 text-white" data-zanim-xs='{"delay":0.2}'>
                            Alumni UKM
                        </h6>
                    </div>
                    <div class="w-100 d-flex d-lg-none"></div>
                    <div class="overflow-hidden col-md-3" data-zanim-timeline="{}" data-zanim-trigger="scroll">
                        <div class="fs-3 fs-lg-4 mb-0 fw-bold text-white mt-lg-5 mt-3 lh-xs"
                            data-zanim-xs='{"delay":0.1}' data-countup='{"endValue":38}'>
                            38
                        </div>
                        <h6 class="fs-0 text-white" data-zanim-xs='{"delay":0.2}'>
                            Penampilan
                        </h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of .container-->
</section>
<!-- <section> close ============================-->
<!-- ============================================-->

<!-- ============================================-->
<!-- <section> begin ============================-->
<section class="bg-light py-5 galeri-kegiatan">
    <style>
        .galeri-kegiatan h3 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #222;
        }

        .galeri-kegiatan .short {
            border: 0;
            height: 3px;
            width: 70px;
            background-color: #0056b3;
            margin: 15px auto;
        }

        /* Card Styling */
        .galeri-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .galeri-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Gambar */
        .galeri-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .galeri-card:hover img {
            transform: scale(1.05);
        }

        /* Body */
        .galeri-card .card-body h5 {
            font-weight: 700;
            color: #333;
        }

        .galeri-card .card-body p {
            margin-bottom: 5px;
            font-size: 0.95rem;
        }

        .galeri-card .lihat-detail {
            color: #0056b3;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .galeri-card .lihat-detail:hover {
            color: #003d80;
        }

        .galeri-card .lihat-detail span {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .galeri-card .lihat-detail:hover span {
            transform: translateX(5px);
        }
    </style>

    <div class="container">
        <div class="text-center mb-5">
            <h3>Galeri Kegiatan Bersama UKM Paduan Suara</h3>
            <hr class="short">
        </div>

        @if (!empty($kegiatan) && $kegiatan->count())
        <div class="row g-4">
            @foreach ($kegiatan as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card galeri-card h-100">
                    @foreach ($item->dokumentasi as $dok)
                    <img src="{{ asset('storage/' . $dok->file_dokumen) }}" alt="Dokumentasi">
                    @break
                    @endforeach
                    <div class="card-body">
                        <h5>{{ $item->nama_kegiatan }}</h5>
                        <p class="text-muted">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-secondary small">{{ $item->lokasi }}</p>
                        <a href="#" class="lihat-detail">Lihat Detail <span>&xrarr;</span></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection
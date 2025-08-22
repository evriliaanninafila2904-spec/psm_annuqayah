<!DOCTYPE html>
<html lang="en-US" dir="ltr">
<!-- Mirrored from prium.github.io/elixir/v3.0.0/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 01 Aug 2025 08:47:37 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>
        @yield('title')
    </title>

    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('user/assets/img/favicons/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('user/assets/img/favicons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('user/assets/img/favicons/favicon-16x16.png') }}" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('user/assets/img/favicons/favicon.ico') }}" />
    <link rel="manifest" href="{{ asset('user/assets/img/favicons/manifest.json') }}" />
    <meta name="msapplication-TileImage" content="{{ asset('user/assets/img/favicons/mstile-150x150.png') }}" />
    <meta name="theme-color" content="#ffffff" />
    <script src="{{ asset('user/vendors/overlayscrollbars/OverlayScrollbars.min.js') }}"></script>

    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="{{ asset('user/vendors/swiper/swiper-bundle.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('user/vendors/hamburgers/hamburgers.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('user/vendors/loaders.css/loaders.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('user/assets/css/theme.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('user/assets/css/user.min.css') }}" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com/" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&amp;family=Open+Sans:wght@300;400;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <style>
        .overlay-white {
            background-color: rgba(255, 255, 255, 0.482);
            /* transparan putih */
            color: #000000 !important;
            /* pastikan teks terlihat */
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: #333;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff;
        }

        .navbar-brand span {
            font-size: 20px;
            color: #aa00ff;
        }
    </style>
</head>

<body>
    @include('user.layout.header')
    <div class="sticky-top bg-white shadow-sm">
        <div class="container py-2">
            <nav class="navbar navbar-expand-lg navbar-light bg-white custom-navbar">
                <style>
                    /* ====== Navbar Modern Styling ====== */
                    .custom-navbar {
                        padding: 0.8rem 1rem;
                        transition: all 0.3s ease-in-out;
                        font-family: 'Segoe UI', sans-serif;
                    }

                    /* Logo */
                    .custom-navbar .navbar-brand img {
                        max-height: 50px;
                        transition: transform 0.3s ease;
                    }

                    .custom-navbar .navbar-brand img:hover {
                        transform: scale(1.08);
                    }

                    /* Menu Link */
                    .custom-navbar .nav-link {
                        font-weight: 500;
                        color: #333;
                        padding: 0.6rem 1rem;
                        transition: all 0.3s ease;
                        position: relative;
                    }

                    .custom-navbar .nav-link::after {
                        content: '';
                        position: absolute;
                        width: 0%;
                        height: 2px;
                        bottom: 0;
                        left: 50%;
                        background-color: #0056b3;
                        transition: all 0.3s ease;
                        transform: translateX(-50%);
                    }

                    .custom-navbar .nav-link:hover::after {
                        width: 60%;
                    }

                    .custom-navbar .nav-link:hover {
                        color: #0056b3;
                    }

                    .custom-navbar .nav-link.active {
                        color: #0056b3;
                        font-weight: 600;
                    }

                    /* Login Button */
                    .custom-navbar .btn-login {
                        background: linear-gradient(135deg, #0056b3, #007bff);
                        color: #fff;
                        font-weight: 600;
                        border-radius: 30px;
                        padding: 0.45rem 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 6px;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 10px rgba(0, 86, 179, 0.3);
                    }

                    .custom-navbar .btn-login:hover {
                        background: linear-gradient(135deg, #004494, #0069d9);
                        transform: translateY(-2px);
                    }

                    /* Dropdown */
                    .custom-navbar .dropdown-menu {
                        border-radius: 12px;
                        border: none;
                        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
                    }

                    .custom-navbar .dropdown-item {
                        padding: 0.6rem 1rem;
                        transition: background-color 0.3s ease;
                    }

                    .custom-navbar .dropdown-item:hover {
                        background-color: rgba(0, 86, 179, 0.08);
                    }

                    /* Scroll Effect */
                    .scrolled {
                        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
                        background-color: #fff !important;
                    }
                </style>

                <a class="navbar-brand" href="/">
                    <img src="{{ asset('user/assets/img/ukm.png') }}" alt="logo">
                </a>

                <!-- Animated Hamburger -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                    aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link active" href="/">Beranda</a></li>
                        <!-- <li class="nav-item"><a class="nav-link" href="/">Tentang</a></li> -->
                        <li class="nav-item"><a class="nav-link" href="/struktur-anggota">Struktur</a></li>
                        @auth
                        @if ($isAvailable)
                        <li class="nav-item"><a class="nav-link" href="{{ route('jadwal') }}">Jadwal Kegiatan</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('lagu') }}">Lagu Cipta</a></li>
                        @endif
                        @endauth
                        <li class="nav-item"><a class="nav-link" href="{{ route('pendaftaran') }}">Pendaftaran</a></li>

                        @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset('user/assets/img/user.png') }}" class="rounded-circle me-2"
                                    width="32" height="32" alt="User Icon">
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="/profil"><i class="bi bi-person-circle me-2"></i>
                                        Profil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit"><i
                                                class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="nav-item ms-3">
                            <a class="btn btn-login" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        @endauth
                    </ul>
                </div>

                <script>
                    // Efek scroll navbar
                    window.addEventListener('scroll', function() {
                        const navbar = document.querySelector('.custom-navbar');
                        if (window.scrollY > 50) {
                            navbar.classList.add('scrolled');
                        } else {
                            navbar.classList.remove('scrolled');
                        }
                    });
                </script>
            </nav>
        </div>
    </div>


    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">
        @yield('content')
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->

    <!--===============================================-->
    <!--    Footer-->
    <!--===============================================-->

    <!-- ============================================-->
    <!-- <section> begin ============================-->
    <section style="background-color: #3d4c6f">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="bg-primary text-white p-5 p-lg-6 rounded-3">
                        <h4 class="text-white fs-1 fs-lg-2 mb-1">
                            Sign up for email alerts
                        </h4>
                        <p class="text-white">Stay current with our latest insights</p>
                        <form class="mt-4">
                            <div class="row align-items-center">
                                <div class="col-md-7 pe-md-0">
                                    <div class="input-group">
                                        <input class="form-control" type="email" placeholder="Enter Email Here" />
                                    </div>
                                </div>
                                <div class="col-md-5 mt-3 mt-md-0">
                                    <div class="d-grid">
                                        <button class="btn btn-warning" type="submit">
                                            <span class="text-primary fw-semi-bold">Submit</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <div class="row">
                        <div class="col-6 col-lg-4 text-white ms-lg-auto">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <a class="text-white" href="contact.html">Contact Us</a>
                                </li>
                                <li class="mb-3"><a class="text-white" href="#!">FAQ</a></li>
                                <li class="mb-3">
                                    <a class="text-white" href="#!">Privacy Policy</a>
                                </li>
                                <li class="mb-3">
                                    <a class="text-white" href="#!">Terms of Use</a>
                                </li>
                                <li class="mb-3">
                                    <a class="text-white" href="#!">Global Office</a>
                                </li>
                                <li class="mb-3">
                                    <a class="text-white" href="#!">Local Office</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-6 col-sm-5 ms-sm-auto">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <a class="text-decoration-none d-flex align-items-center" href="#!">
                                        <span class="brand-icon me-3"><span class="fab fa-linkedin-in"></span></span>
                                        <h5 class="fs-0 text-white mb-0 d-inline-block">
                                            Linkedin
                                        </h5>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a class="text-decoration-none d-flex align-items-center" href="#!">
                                        <span class="brand-icon me-3"><span class="fab fa-twitter"></span></span>
                                        <h5 class="fs-0 text-white mb-0 d-inline-block">
                                            Twitter
                                        </h5>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a class="text-decoration-none d-flex align-items-center" href="#!">
                                        <span class="brand-icon me-3"><span class="fab fa-facebook-f"></span></span>
                                        <h5 class="fs-0 text-white mb-0 d-inline-block">
                                            Facebook
                                        </h5>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a class="text-decoration-none d-flex align-items-center" href="#!">
                                        <span class="brand-icon me-3"><span
                                                class="fab fa-google-plus-g"></span></span>
                                        <h5 class="fs-0 text-white mb-0 d-inline-block">
                                            Google+
                                        </h5>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of .container-->
    </section>
    <!-- <section> close ============================-->
    <!-- ============================================-->

    <footer class="footer bg-primary text-center py-4">
        <div class="container">
            <div class="row align-items-center opacity-85 text-white">
                <div class="col-sm-3 text-sm-start">
                    <a href="index-2.html"><img src="{{ asset('user/assets/img/ukm.png') }}" alt="logo" /></a>
                </div>
                <div class="col-sm-6 mt-3 mt-sm-0">
                    <p class="lh-lg mb-0 fw-semi-bold">
                        &copy; Copyright 2025 Vokalink.
                    </p>
                </div>
                <div class="col text-sm-end mt-3 mt-sm-0">
                    <span class="fw-semi-bold">Designed by </span><a class="text-white"
                        href="https://themewagon.com/" target="_blank">Ukm Paduan Suara Universitas Annuqayah</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="{{ asset('user/vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('user/vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('user/vendors/is/is.min.js') }}"></script>
    <script src="{{ asset('user/vendors/bigpicture/BigPicture.js') }}"></script>
    <script src="{{ asset('user/vendors/countup/countUp.umd.js') }}"></script>
    <script src="{{ asset('user/vendors/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('user/vendors/fontawesome/all.min.js') }}"></script>
    <script src="{{ asset('user/vendors/lodash/lodash.min.js') }}"></script>
    <script src="{{ asset('user/vendors/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('user/vendors/gsap/gsap.js') }}"></script>
    <script src="{{ asset('user/vendors/gsap/customEase.js') }}"></script>
    <script src="{{ asset('user/assets/js/theme.js') }}"></script>
</body>

<!-- Mirrored from prium.github.io/elixir/v3.0.0/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 01 Aug 2025 08:48:10 GMT -->

</html>
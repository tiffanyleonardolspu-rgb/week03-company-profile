<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Vivid Printz</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1a1a1a;
            background: #ffffff;
        }

        /* NAVBAR */

        .navbar {
            border-bottom: 1px solid #e5e5e5;
            background: #ffffff;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .nav-link {
            color: #444 !important;
            font-weight: 500;
            margin-left: 15px;
        }

        .nav-link:hover {
            color: #000 !important;
        }

        /* HERO */

        .hero {
            min-height: 650px;
            background: #f1f1f1;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(3rem, 7vw, 6rem);
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -3px;
        }

        .hero p {
            max-width: 650px;
            font-size: 1.15rem;
            color: #666;
        }

        .hero-label {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #666;
        }

        /* BUTTON */

        .btn-dark {
            background: #111;
            border-color: #111;
        }

        .btn-dark:hover {
            background: #333;
            border-color: #333;
        }
/* ABOUT HERO */

.about-hero {
    min-height: 500px;

    position: relative;

    display: flex;
    align-items: center;

    overflow: hidden;

    background-image: url('/images/about-hero.png');
    background-size: cover;
    background-position: center;
}

.about-hero::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    background: linear-gradient(
        to right,
        rgba(245, 245, 245, 0.98),
        rgba(245, 245, 245, 0.75),
        rgba(245, 245, 245, 0.15)
    );
}

.about-hero-content {
    position: relative;

    z-index: 2;

    width: 55%;

    padding-left: 7%;
}

.about-hero-content h1 {
    font-size: clamp(3rem, 6vw, 5.5rem);

    font-weight: 800;

    line-height: 0.95;

    letter-spacing: -3px;

    color: #111;
}

/* SERVICES HERO */

.services-hero {
    min-height: 500px;

    position: relative;

    display: flex;
    align-items: center;

    overflow: hidden;

    background-image: url('/images/services-hero.png');
    background-size: cover;
    background-position: center;
}

.services-hero::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    background: linear-gradient(
        to right,
        rgba(245, 245, 245, 0.98),
        rgba(245, 245, 245, 0.75),
        rgba(245, 245, 245, 0.15)
    );
}

.services-hero-content {
    position: relative;

    z-index: 2;

    width: 55%;

    padding-left: 7%;
}

.services-hero-content h1 {
    font-size: clamp(3rem, 6vw, 5.5rem);

    font-weight: 800;

    line-height: 0.95;

    letter-spacing: -3px;

    color: #111;
}
/* CONTACT HERO */

.contact-hero {
    min-height: 500px;

    position: relative;

    display: flex;
    align-items: center;

    overflow: hidden;

    background-image: url('/images/contact-hero.png');
    background-size: cover;
    background-position: center;
}

.contact-hero::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    background: linear-gradient(
        to right,
        rgba(245, 245, 245, 0.98),
        rgba(245, 245, 245, 0.75),
        rgba(245, 245, 245, 0.10)
    );
}

.contact-hero-content {
    position: relative;

    z-index: 2;

    width: 55%;

    padding-left: 7%;
}

.contact-hero-content h1 {
    font-size: clamp(3rem, 6vw, 5.5rem);

    font-weight: 800;

    line-height: 0.95;

    letter-spacing: -3px;

    color: #111;
}

/* ABOUT PAGE */

.about-hero {
    min-height: 420px;
}

.about-page-story {
    padding: 80px 0;
}

.about-page-team {
    padding: 80px 0;
}
        /* SECTIONS */

        .section {
            padding: 100px 0;
        }

        .section-gray {
            background: #f5f5f5;
        }

        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #777;
        }

        .section-title {
            font-weight: 700;
            font-size: 2.8rem;
        }

        .section-description {
            color: #666;
            max-width: 650px;
        }

        /* SERVICE CARDS */

        /* SERVICE CARDS */

.service-card {
    height: 100%;
    padding: 0;

    background: #ffffff;

    border: 1px solid #dedede;

    overflow: hidden;

    transition: all 0.3s ease;
}

.service-card:hover {
    background: #111;
    color: #fff;

    transform: translateY(-5px);
}


/* SERVICE IMAGES */

.service-image {
    width: 100%;
    height: 220px;

    object-fit: cover;

    object-position: center;

    display: block;
}


/* SERVICE CONTENT */

.service-card-content {
    padding: 30px;
}

.service-card:hover p {
    color: #ccc;
}

.service-icon {
    font-size: 2rem;

    margin-bottom: 25px;
}

.service-number {
    color: #888;

    font-size: 0.8rem;

    font-weight: 700;

    letter-spacing: 2px;

    margin-bottom: 15px;
}

.service-card p {
    color: #666;
}

        /* ABOUT */

        .about-box {
            background: #f1f1f1;
            padding: 45px;
            border-left: 5px solid #111;
        }

        /* VALUES */

        .value-card {
            padding: 30px;
            background: #f5f5f5;
            height: 100%;
        }

        /* CONTACT */

        .contact-box {
            border: 1px solid #ddd;
            padding: 40px;
            height: 100%;
        }

        .form-control {
            border-radius: 0;
            border: 1px solid #ccc;
            padding: 14px;
        }

        .form-control:focus {
            border-color: #111;
            box-shadow: none;
        }

        /* FOOTER */

        .footer {
            background: #111;
            color: white;
        }

        .footer p {
            color: #aaa;
        }

        .footer a {
            color: #aaa;
            text-decoration: none;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            color: #777;
        }

        /* =========================
   HERO
========================= */

.hero {
    min-height: 650px;

    position: relative;

    display: flex;
    align-items: center;

    overflow: hidden;

    background: #f1f1f1;
}


/* HERO IMAGE */

.hero-image {
    position: absolute;

    top: 0;
    right: 0;

    width: 58%;
    height: 100%;

    background-image: url('/images/hero-printing.png');

    background-size: cover;

    background-position: center;

    z-index: 1;
}


/* Fade image into text area */

.hero-image::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 40%;
    height: 100%;

    background: linear-gradient(
        to right,
        #f1f1f1,
        rgba(241, 241, 241, 0)
    );
}


/* HERO CONTENT */

.hero-content {
    position: relative;

    z-index: 2;

    width: 52%;

    padding-left: 7%;
}


.hero h1 {
    font-size: clamp(3rem, 7vw, 6rem);

    font-weight: 800;

    line-height: 0.95;

    letter-spacing: -3px;

    color: #111;
}


.hero p {
    max-width: 650px;

    font-size: 1.15rem;

    color: #555;
}


.hero-label {
    font-size: 0.8rem;

    font-weight: 700;

    letter-spacing: 3px;

    text-transform: uppercase;

    color: #666;

    margin-bottom: 20px;
}

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .hero {
                min-height: 550px;
            }

            .hero h1 {
                letter-spacing: -2px;
            }

            .section {
                padding: 70px 0;
            }

            .section-title {
                font-size: 2.2rem;
            }

        }

        /* SERVICES PAGE */

.services-hero {
    min-height: 380px;
}

.services-hero-content {
    padding-left: 7%;
}

.service-image {
    width: 100%;
    height: 210px;
    object-fit: cover;
}

.service-card {
    height: 100%;
}

.service-card-content {
    padding: 25px;
}
/* CONTACT PAGE */

.contact-hero {
    min-height: 330px;
}

.contact-hero-content {
    padding-left: 7%;
}

.contact-hero-content h1 {
    font-size: clamp(3rem, 5vw, 5rem);
}

.contact-box {
    padding: 25px;
}

    </style>

</head>

<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
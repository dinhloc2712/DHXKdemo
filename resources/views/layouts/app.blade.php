<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('meta_title', config('app.name', 'KBTECH'))</title>
    <meta name="description" content="@yield('meta_description', 'KBTECH chuyên sâu các lĩnh vực: Du học Nhật Bản, Hàn Quốc, Đài Loan, Đức, Canada, Mỹ,... Xuất khẩu lao động, Kỹ sư, Định cư các nước Nhật Bản, Hàn Quốc, Đài Loan, Đức, Mỹ, Canada,...')">
    <meta name="keywords" content="@yield('meta_keywords', 'Du học Nhật Bản, Hàn Quốc, Đài Loan, Đức, Canada, Mỹ, Xuất khẩu lao động, Kỹ sư, Định cư, KBTECH')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', config('app.name', 'KBTECH'))">
    <meta property="og:description" content="@yield('meta_description', 'KBTECH chuyên sâu các lĩnh vực: Du học Nhật Bản, Hàn Quốc, Đài Loan, Đức, Canada, Mỹ,... Xuất khẩu lao động, Kỹ sư, Định cư các nước Nhật Bản, Hàn Quốc, Đài Loan, Đức, Mỹ, Canada,...')">
    <meta property="og:image" content="@yield('meta_image', asset('img/og-image.jpg'))">

    <!-- PWA / Add to Home Screen -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#003366">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="KBTECH">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Montserrat:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Schema.org Markup -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "@yield('meta_title', config('app.name', 'KBTECH'))",
        "url": "{{ url()->current() }}",
        "description": "@yield('meta_description', 'KBTECH chuyên sâu các lĩnh vực: Du học Nhật Bản, Hàn Quốc, Đài Loan, Đức, Canada, Mỹ,... Xuất khẩu lao động, Kỹ sư, Định cư các nước Nhật Bản, Hàn Quốc, Đài Loan, Đức, Mỹ, Canada,...')"
    }
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BKZKF6F9ST"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-BKZKF6F9ST');
    </script>
    @yield('schema')

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --font-main: 'Inter', sans-serif;
            --font-heading: 'Montserrat', sans-serif;
        }

        body {
            font-family: var(--font-main);
            color: #2D3748;
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: var(--font-heading);
            font-weight: 700;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }

        /* Block Spacer Helper */
        .block-spacer {
            width: 100%;
        }

        /* Block Divider Helper */
        .block-divider {
            width: 100%;
            border-top: 2px solid #e2e8f0;
            margin: 2rem 0;
        }

        /* Animation */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    @yield('styles')
</head>

<body>

    <main id="app">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Scroll reveal animation
        const reveal = () => {
            const reveals = document.querySelectorAll(".reveal");
            for (let i = 0; i < reveals.length; i++) {
                const windowHeight = window.innerHeight;
                const elementTop = reveals[i].getBoundingClientRect().top;
                const elementVisible = 150;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        };

        window.addEventListener("scroll", reveal);
        // Fire once on load
        reveal();
    </script>
    @stack('modals')
    @yield('scripts')
</body>

</html>

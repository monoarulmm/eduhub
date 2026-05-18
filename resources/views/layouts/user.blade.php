<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- meta tag -->
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta name="description" content="">
    <!-- responsive tag -->
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- responsive tag -->
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
    <!-- Google Fonts: Noto Sans Bengali -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali&display=swap" rel="stylesheet">
    <link href="https://fonts.maateen.me/vrinda/font.css" rel="stylesheet">



    @include('content.user.section.style')
    <!-- Bootstrap JS Bundle (includes Popper for dropdowns) -->
    {{-- `` --}}

    <!-- Body padding to prevent overlap -->
    <!-- Body padding to prevent overlap -->
    <!-- CSS for spacing -->
    <style>
        body {
            padding-top: 80px;
            /* Toolbar + Navbar combined height */
        }

        @media(max-width: 992px) {
            body {
                padding-top: 90px;
                /* Adjust for tablet */
            }
        }

        @media(max-width: 576px) {
            body {
                padding-top: 100px;
                /* Adjust for mobile */
            }
        }
    </style>

    <!-- Smooth Scroll CSS -->
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="home2" style="background: @yield('bg_color', 'linear-gradient(135deg, #FFDEE9, #B5FFFC, #FFF3B0)');">

    <!--Preloader area start here-->



    @yield('content')




    {{-- @include('content.user.section.footer') --}}

    <!-- start scrollUp  -->
    <div id="scrollUp">
        <i class="fa fa-angle-up"></i>
    </div>


    @include('content.user.section.script')

    <script>
        const navbar = document.querySelector('.navbar');
        const logoImg = document.getElementById('logoImg');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow');
                logoImg.style.height = '30px';
            } else {
                navbar.classList.remove('shadow');
                logoImg.style.height = '40px';
            }
        });

        navLinks = document.querySelectorAll('#mainMenu .nav-link');
        var navbarCollapse = document.getElementById('mainMenu');

        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                // Collapse the navbar if it is shown (mobile view)
                if (navbarCollapse.classList.contains('show')) {
                    var bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                        toggle: true
                    });
                }
            });
        });
    </script>
</body>


</html>

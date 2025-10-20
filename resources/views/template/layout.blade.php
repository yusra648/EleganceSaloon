<!DOCTYPE html>
<html lang="en">

<head>
    <title>Elegance Salon</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords"
        content="Barber Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template,
        Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css" media="all">
    <link rel="stylesheet" href="{{ asset('css/fontawesome-all.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/easy-responsive-tabs.css') }}">

</head>
<style>/* Only if you're using plain CSS */
/* Full Glass Footer */
#elegance-footer {
    background: transparent;
    margin: 0;
    padding: 0;
}

.elegance-footer-wrapper {
    max-width: 100%;
    margin: auto;
    padding: 3rem 2rem;
    background: rgba(11, 12, 35, 0.65);
    backdrop-filter: blur(25px);
    border-radius: 2rem 2rem 0 0;
    color: #DAD8E9;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

/* Logo Box */
.logo-box {
    width: 300px;
    height:150px;
   

   
   
    
}

.logo-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Form */
.elegance-footer-wrapper form input[type="email"] {
    padding: 0.6rem 1.2rem;
    border-radius: 9999px;
    border: none;
    max-width: 350px;
    width: 100%;
    background: rgba(255, 255, 255, 0.05);
    color: #DAD8E9;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.elegance-footer-wrapper form input::placeholder {
    color: #DAD8E980;
}

.elegance-footer-wrapper form button {
    background-color: #A95B95;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 9999px;
    border: none;
    transition: 0.3s ease-in-out;
}

.elegance-footer-wrapper form button:hover {
    background-color: #94487F;
}

/* Social Icons */
.footer-social {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
}

.footer-social a {
    color: #DAD8E9;
    font-size: 22px;
    transition: all 0.3s ease;
}

.footer-social a:hover {
    color: #A95B95;
    transform: scale(1.2);
}

/* Footer Text */
.footer-bottom p {
    color: #AAA;
    font-size: 14px;
    margin: 0;
}<style>
/* Full Width Navbar with Background */
.glass-navbar {
    background: rgba(11, 12, 35, 0.92); /* Slightly less transparent */
    backdrop-filter: blur(10px);
    border-radius: 0 0 12px 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    width: 100%;
}

/* Nav Items */
.navbar-nav .nav-link {
    color: #DAD8E9 !important;
    font-weight: 500;
    padding: 0.5rem 1rem;
    transition: all 0.3s ease-in-out;
}

.navbar-nav .nav-link:hover {
    color: #A95B95 !important;
    transform: translateY(-1px);
}

/* Logo */
.navbar-brand img {
    height: 48px;
    width: auto;
    object-fit: contain;
    background: none;
    border: none;
}

/* Custom Buttons */
.btn-primary-nav {
    background-color: #A95B95;
    color: white;
    border-radius: 50rem;
    padding: 5px 18px;
    font-weight: 500;
    transition: 0.3s ease;
    border: none;
}

.btn-primary-nav:hover {
    background-color: #94487F;
    color: white;
}

.btn-outline-primary-nav {
    border: 1px solid #DAD8E9;
    color: #DAD8E9;
    background: transparent;
    border-radius: 50rem;
    padding: 5px 18px;
    font-weight: 500;
    transition: 0.3s ease;
}

.btn-outline-primary-nav:hover {
    background: #DAD8E9;
    color: #0B0C23;
}
</style>

<body>
<!-- Header -->
<header>
    <div class="container-fluid px-0">
        <nav class="navbar navbar-expand-lg navbar-dark glass-navbar px-4 py-2">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="">
                <img src="{{ asset('images/logo.png') }}" alt="Elegance Logo">
            </a>

            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#eleganceNavbar"
                aria-controls="eleganceNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse justify-content-end" id="eleganceNavbar">
                <ul class="navbar-nav align-items-center gap-lg-4 text-uppercase">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about-section">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Team</a></li>
                    <li class="nav-item"><a class="nav-link" href="#section-testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#elegance-pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#appointment-section">Appointment</a></li>
                    <li class="nav-item"><a class="nav-link" href="#section-locate-us">Contact</a></li>
                    <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-outline-primary-nav">Login</a></li>
                    <li class="nav-item"><a href="{{ route('user.flow') }}" class="btn btn-primary-nav">Register</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<!-- Page Content -->
@yield('content')

    <!-- Footer -->
  <!-- Professional Footer -->
<section id="elegance-footer" class="w-100 mt-5">
    <div class="elegance-footer-wrapper px-4 py-5">
        
        <!-- Logo -->
        <!-- Logo Redirect -->
<div class="footer-logo-wrapper text-center mb-4">
    <a href="{{ route('home') }}" class="logo-link">
        <div class="logo-box mx-auto">
            <img src="{{ asset('images/logo.png') }}" alt="Elegance Salon Logo">
        </div>
    </a>
</div>


        <!-- Newsletter Heading -->
        <h2 class="text-center mb-2">Subscribe to our Newsletter</h2>
        <p class="text-center mb-4">Stay in touch with latest styles, offers, and updates.</p>

        <!-- Form -->
        <form action="{{ route('newsletter.send') }}" method="post" class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3 mb-4">
            @csrf
            <input type="email" name="email" placeholder="Enter your email..." required>
            <button type="submit">
                <i class="fas fa-paper-plane me-1"></i> Subscribe
            </button>
        </form>

        <!-- Social Icons -->
        <div class="footer-social text-center mb-5">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom text-center pt-3">
            <p>© 2025 Elegance Salon. All Rights Reserved. Designed by <b>Hussain</b></p>
        </div>

    </div>
</section>



    <!-- JS Scripts -->
    <script src="{{ asset('js/jquery-2.2.3.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/easy-responsive-tabs.js') }}"></script>
    <script src="{{ asset('js/jquery.flexisel.js') }}"></script>
    <script src="{{ asset('js/jquery-ui.js') }}"></script>
    <script src="{{ asset('js/responsiveslides.min.js') }}"></script>
    <script src="{{ asset('js/SmoothScroll.min.js') }}"></script>
    <script src="{{ asset('js/move-top.js') }}"></script>
    <script src="{{ asset('js/easing.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#horizontalTab').easyResponsiveTabs({
                type: 'default',
                width: 'auto',
                fit: true,
                closed: 'accordion',
                activate: function (event) {
                    var $tab = $(this);
                    var $info = $('#tabInfo');
                    var $name = $('span', $info);
                    $name.text($tab.text());
                    $info.show();
                }
            });

            $('#verticalTab').easyResponsiveTabs({
                type: 'vertical',
                width: 'auto',
                fit: true
            });

            $("#flexiselDemo1").flexisel({
                visibleItems: 1,
                animationSpeed: 1000,
                autoPlay: false,
                autoPlaySpeed: 3000,
                pauseOnHover: true,
                enableResponsiveBreakpoints: true,
                responsiveBreakpoints: {
                    portrait: { changePoint: 480, visibleItems: 1 },
                    landscape: { changePoint: 640, visibleItems: 1 },
                    tablet: { changePoint: 768, visibleItems: 1 }
                }
            });

            $("#datepicker,#datepicker1,#datepicker2,#datepicker3").datepicker();

            $("#slider3").responsiveSlides({
                auto: true,
                pager: true,
                nav: false,
                speed: 500,
                namespace: "callbacks"
            });

            $(".scroll").click(function (event) {
                event.preventDefault();
                $('html,body').animate({
                    scrollTop: $(this.hash).offset().top
                }, 1000);
            });

            $().UItoTop({ easingType: 'easeOutQuart' });
        });
    </script>

    <!-- Optional script stack for child views -->
    @stack('scripts')

</body>
</html>

<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{ url('/') }}">
                    <h5 class="text-white">RadWell</h5>
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}#about">About Us</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}#services">Services</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}#features">Features</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}#testimonial">Testimonial</a>
                            </li>

                            <li class="nav-item highlighted-menu">
                                <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Header Btn Start -->
                    <div class="header-btn d-inline-flex">
                        <a href="{{ route('contact') }}" class="btn-default btn-highlighted">
                            Contact Us
                        </a>
                    </div>
                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->

                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->
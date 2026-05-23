@extends('layouts.app')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <!-- Section Title Start -->
                        <div class="section-title dark-section">
                            <h3 class="wow fadeInUp">welcome to fintech solutions</h3>
                            <h1 class="text-anime-style-2" data-cursor="-opaque">
                                <span>Secure</span> Payin & Payout Solutions
                            </h1>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">
                                Simplifying digital transactions with reliable payin and payout services,
                                ensuring fast, secure, and seamless financial operations for your business.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Hero Content Body Start -->
                        <div class="hero-content-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Hero Button Start -->
                            <div class="hero-btn">
                                <a href="{{ route('contact') }}" class="btn-default">get started</a>
                            </div>
                            <!-- Hero Button End -->

                            <!-- Hero Introduction Video Start -->
                            <div class="hero-introduction-video">
                                <!-- Video Play Button Start -->
                                <div class="video-play-button">
                                    <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                                        data-cursor-text="Play">
                                        <img src="{{ asset('assets/images/icon-play.svg') }}" alt="" />
                                    </a>
                                    <p>watch demo</p>
                                </div>
                                <!-- Video Play Button End -->
                            </div>
                            <!-- Hero Introduction Video End -->
                        </div>
                        <!-- Hero Content Body End -->

                        <!-- Hero Content Footer Start -->
                        <div class="hero-content-footer">
                            <h2 class="wow fadeInUp" data-wow-delay="0.6s">
                                trusted by partners :
                            </h2>

                            <!-- Hero Client Slider Start -->
                            <div class="hero-client-slider">
                                <div class="swiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="client-logo">
                                                <img src="{{ asset('assets/images/client-logo-1.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="swiper-slide">
                                            <div class="client-logo">
                                                <img src="{{ asset('assets/images/client-logo-2.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="swiper-slide">
                                            <div class="client-logo">
                                                <img src="{{ asset('assets/images/client-logo-3.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="swiper-slide">
                                            <div class="client-logo">
                                                <img src="{{ asset('assets/images/client-logo-1.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="swiper-slide">
                                            <div class="client-logo">
                                                <img src="{{ asset('assets/images/client-logo-2.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="swiper-slide">
                                            <div class="client-logo">
                                                <img src="{{ asset('assets/images/client-logo-3.svg') }}" alt="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Hero Client Slider End -->
                        </div>
                        <!-- Hero Content Footer End -->
                    </div>
                    <!-- Hero Content End -->
                </div>

                <div class="col-lg-6">
                    <!-- Hero Image Start -->
                    <div class="hero-image">
                        <!-- Hero Img Start -->
                        <div class="hero-img">
                            <figure>
                                <img src="{{ asset('assets/images/hero-img.png') }}" alt="" />
                            </figure>
                        </div>
                        <!-- Hero Img End -->

                        <!-- Company Experience Box Start -->
                        <div class="company-experience">
                            <h3><span class="counter">25</span>+</h3>
                            <p>Years of excellence in fintech services</p>
                        </div>
                        <!-- Company Experience Box End -->
                    </div>
                    <!-- Hero Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- About Us Section Start -->
    <div class="about-us" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- About Us Images Start -->
                    <div class="about-us-images">
                        <!-- About Image 1 Start -->
                        <div class="about-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/about-img-1.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- About Image 1 End -->

                        <!-- About Image 2 Start -->
                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/about-img-2.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- About Image 2 End -->

                        <!-- Contact Circle Start -->
                        <div class="contact-circle">
                            <img src="{{ asset('assets/images/contact-us-img.svg') }}" alt="" />
                        </div>
                        <!-- Contact Circle End -->
                    </div>
                    <!-- About Us Images End -->
                </div>

                <div class="col-lg-6">
                    <!-- About Us Content Start -->
                    <div class="about-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">about us</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Reliable fintech solutions for <span>digital payments</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">
                                We specialize in secure payin and payout solutions that help businesses
                                manage digital transactions smoothly. Our platform is built to deliver
                                speed, security, and reliability for seamless financial operations.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Content body Start -->
                        <div class="about-content-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <!-- About Content Info Start -->
                                    <div class="about-content-info">
                                        <!-- About Goal Box Start -->
                                        <div class="about-goal-box wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="icon-box">
                                                <img src="{{ asset('assets/images/icon-financial-strategies.svg') }}"
                                                    alt="" />
                                            </div>

                                            <div class="about-goal-box-content">
                                                <h3>secure transactions</h3>
                                                <p>
                                                    Fast and secure payment solutions designed for modern businesses.
                                                </p>
                                            </div>
                                        </div>
                                        <!-- About Goal Box End -->

                                        <!-- About Contact Box Start -->
                                        <div class="about-contact-box wow fadeInUp" data-wow-delay="0.6s">
                                            <div class="icon-box">
                                                <img src="{{ asset('assets/images/icon-phone.svg') }}" alt="" />
                                            </div>

                                            <div class="about-contact-content">
                                                <p><a href="tel:658456975">+(658) 456-975</a></p>
                                            </div>
                                        </div>
                                        <!-- About Contact Box End -->
                                    </div>
                                    <!-- About Content Info End -->
                                </div>

                                <div class="col-md-6">
                                    <!-- About Author Box Start -->
                                    <div class="about-author-box wow fadeInUp" data-wow-delay="0.4s">
                                        <!-- About Info Box Start -->
                                        <div class="about-info-box">
                                            <figure class="image-anime reveal">
                                                <img src="{{ asset('assets/images/author-1.jpg') }}" alt="" />
                                            </figure>

                                            <div class="about-author-content">
                                                <h3>Fintech Team</h3>
                                                <p>Payment Experts</p>
                                            </div>
                                        </div>
                                        <!-- About Info Box End -->

                                        <!-- About Info List Start -->
                                        <div class="about-info-list">
                                            <ul>
                                                <li>secure payin</li>
                                                <li>instant payout</li>
                                                <li>24/7 support</li>
                                            </ul>
                                        </div>
                                        <!-- About Info List End -->
                                    </div>
                                    <!-- About Author Box End -->
                                </div>
                            </div>
                        </div>
                        <!-- About Content body End -->
                    </div>
                    <!-- About Us Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Our Services Section Start -->
    <div class="our-services" id="services">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Service Content Start -->
                    <div class="our-service-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">services</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Reliable fintech payment services <span>for growth</span>
                            </h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Section content Button Start -->
                        <div class="service-content-btn wow fadeInUp" data-wow-delay="0.25s">
                            <a href="#" class="btn-default">all services</a>
                        </div>
                        <!-- Section content Button End -->
                    </div>
                    <!-- Service Content End -->
                </div>

                <div class="col-lg-8">
                    <!-- Our Service List Start -->
                    <div class="our-service-list">

                        <div class="service-item">
                            <div class="service-no">
                                <h2>01</h2>
                            </div>
                            <div class="service-content-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-service-1.svg') }}" alt="" />
                                </div>

                                <div class="service-item-content">
                                    <h3>payin solutions</h3>
                                    <p>
                                        Secure payment collection solutions for businesses with fast transaction processing.
                                    </p>
                                    <a href="#" class="service-btn">
                                        <img src="{{ asset('assets/images/arrow-white.svg') }}" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="service-item">
                            <div class="service-no">
                                <h2>02</h2>
                            </div>
                            <div class="service-content-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-service-2.svg') }}" alt="" />
                                </div>

                                <div class="service-item-content">
                                    <h3>payout services</h3>
                                    <p>
                                        Instant payout services to transfer funds securely to customers and partners.
                                    </p>
                                    <a href="#" class="service-btn">
                                        <img src="{{ asset('assets/images/arrow-white.svg') }}" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="service-item">
                            <div class="service-no">
                                <h2>03</h2>
                            </div>
                            <div class="service-content-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-service-3.svg') }}" alt="" />
                                </div>

                                <div class="service-item-content">
                                    <h3>payment gateway integration</h3>
                                    <p>
                                        Seamless API integration for accepting online payments across multiple channels.
                                    </p>
                                    <a href="#" class="service-btn">
                                        <img src="{{ asset('assets/images/arrow-white.svg') }}" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="service-item">
                            <div class="service-no">
                                <h2>04</h2>
                            </div>
                            <div class="service-content-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-service-4.svg') }}" alt="" />
                                </div>

                                <div class="service-item-content">
                                    <h3>wallet management</h3>
                                    <p>
                                        Smart wallet solutions to manage balances, settlements, and transactions
                                        efficiently.
                                    </p>
                                    <a href="#" class="service-btn">
                                        <img src="{{ asset('assets/images/arrow-white.svg') }}" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="service-item">
                            <div class="service-no">
                                <h2>05</h2>
                            </div>
                            <div class="service-content-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-service-5.svg') }}" alt="" />
                                </div>

                                <div class="service-item-content">
                                    <h3>fraud prevention</h3>
                                    <p>
                                        Advanced security measures to detect fraud and ensure safe payment transactions.
                                    </p>
                                    <a href="#" class="service-btn">
                                        <img src="{{ asset('assets/images/arrow-white.svg') }}" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="service-item">
                            <div class="service-no">
                                <h2>06</h2>
                            </div>
                            <div class="service-content-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-service-6.svg') }}" alt="" />
                                </div>

                                <div class="service-item-content">
                                    <h3>transaction reports</h3>
                                    <p>
                                        Real-time reporting tools to monitor transactions and manage payment insights.
                                    </p>
                                    <a href="#" class="service-btn">
                                        <img src="{{ asset('assets/images/arrow-white.svg') }}" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- Our Service List End -->

                    <!-- Service Footer Start -->
                    <div class="service-footer wow fadeInUp" data-wow-delay="0.8s">
                        <p>
                            Let's build secure payment solutions together.
                            <a href="{{ route('contact') }}">Get Free Quote</a>
                        </p>
                    </div>
                    <!-- Service Footer End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Services Section End -->

    <!-- Why Choose Us Section Start -->
    <div class="why-choose-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Why Choose Content Start -->
                    <div class="why-choose-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">why choose us</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Why trust us for <span>digital payments</span>
                            </h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Why Choose Box List Start -->
                        <div class="why-choose-box-list">
                            <!-- Why Choose Box Start -->
                            <div class="why-choose-box wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-why-choose-1.svg') }}" alt="" />
                                </div>

                                <div class="why-choose-box-content">
                                    <h3>secure transactions</h3>
                                    <p>
                                        Advanced payment security to ensure safe and reliable transactions every time.
                                    </p>
                                </div>
                            </div>
                            <!-- Why Choose Box End -->

                            <!-- Why Choose Box Start -->
                            <div class="why-choose-box wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-why-choose-2.svg') }}" alt="" />
                                </div>

                                <div class="why-choose-box-content">
                                    <h3>fast settlements</h3>
                                    <p>
                                        Quick and efficient settlement process to keep your business running smoothly.
                                    </p>
                                </div>
                            </div>
                            <!-- Why Choose Box End -->
                        </div>
                        <!-- Why Choose Box List End -->

                        <!-- Why Choose List Start -->
                        <div class="why-choose-list wow fadeInUp" data-wow-delay="0.4s">
                            <ul>
                                <li>secure payin & payout solutions</li>
                                <li>real-time transaction monitoring</li>
                            </ul>
                        </div>
                        <!-- Why Choose List End -->
                    </div>
                    <!-- Why Choose Content End -->
                </div>

                <div class="col-lg-6">
                    <!-- Why Choose Image Start -->
                    <div class="why-choose-image">
                        <!-- Why Choose Image 1 Start -->
                        <div class="why-choose-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/why-choose-img-1.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- Why Choose Image 1 End -->

                        <!-- Why Choose Image 2 Start -->
                        <div class="why-choose-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/why-choose-img-2.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- Why Choose Image 2 End -->

                        <!-- Why Choose Contact Circle Start -->
                        <div class="why-choose-contact-circle">
                            <img src="{{ asset('assets/images/contact-us-img.svg') }}" alt="" />
                        </div>
                        <!-- Why Choose Contact Circle Start -->
                    </div>
                    <!-- Why Choose Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us Section End -->

    <!-- Our Feature Section Stat -->
    <div class="our-feature" id="features">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title dark-section">
                        <h3 class="wow fadeInUp">our feature</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            Key features of our fintech <span>payment solutions</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Button Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.2s">
                        <a href="{{ route('contact') }}" class="btn-default">contact now</a>
                    </div>
                    <!-- Section Button End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Our Feature List Start -->
                    <div class="our-feature-list">

                        <div class="our-feature-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset('assets/images/icon-our-feature-1.svg') }}" alt="" />
                            </div>
                            <div class="feature-item-content">
                                <h3>secure transactions</h3>
                                <p>
                                    Our platform ensures safe and encrypted digital payment transactions for businesses.
                                </p>
                            </div>
                        </div>

                        <div class="our-feature-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset('assets/images/icon-our-feature-2.svg') }}" alt="" />
                            </div>
                            <div class="feature-item-content">
                                <h3>instant settlements</h3>
                                <p>
                                    Fast payout settlements help businesses manage cash flow without delays.
                                </p>
                            </div>
                        </div>

                        <div class="our-feature-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset('assets/images/icon-our-feature-3.svg') }}" alt="" />
                            </div>
                            <div class="feature-item-content">
                                <h3>real-time tracking</h3>
                                <p>
                                    Monitor all payin and payout transactions in real time with complete visibility.
                                </p>
                            </div>
                        </div>

                        <div class="our-feature-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="{{ asset('assets/images/icon-our-feature-4.svg') }}" alt="" />
                            </div>
                            <div class="feature-item-content">
                                <h3>fraud protection</h3>
                                <p>
                                    Advanced fraud detection systems keep your payment ecosystem safe and reliable.
                                </p>
                            </div>
                        </div>

                        <div class="our-feature-item wow fadeInUp" data-wow-delay="0.8s">
                            <div class="icon-box">
                                <img src="{{ asset('assets/images/icon-our-feature-5.svg') }}" alt="" />
                            </div>
                            <div class="feature-item-content">
                                <h3>api integration</h3>
                                <p>
                                    Easy API integration allows smooth payment processing across multiple platforms.
                                </p>
                            </div>
                        </div>

                        <div class="our-feature-item wow fadeInUp" data-wow-delay="1s">
                            <div class="icon-box">
                                <img src="{{ asset('assets/images/icon-our-feature-6.svg') }}" alt="" />
                            </div>
                            <div class="feature-item-content">
                                <h3>business insights</h3>
                                <p>
                                    Access detailed reports and analytics to optimize your transaction performance.
                                </p>
                            </div>
                        </div>

                    </div>
                    <!-- Our Feature List End -->
                </div>

                <div class="col-lg-12">
                    <!-- Our Featured Footer Start -->
                    <div class="our-feature-footer wow fadeInUp" data-wow-delay="1.2s">
                        <p>
                            <span>Free</span> Let's build secure fintech solutions together.
                            <a href="{{ route('contact') }}">Get Free Quote</a>
                        </p>
                    </div>
                    <!-- Our Featured Footer End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Feature Section End -->

    <!-- Some Fact Section Start -->
    <div class="fact-counter">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Fact Counter Image Start -->
                    <div class="fact-counter-image">
                        <!-- Fact Counter img Start -->
                        <div class="fact-counter-img">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/fact-counter-img.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- Fact Counter img End -->

                        <!-- Fact Counter Skillbar Start -->
                        <div class="fact-counter-skillbar">
                            <img src="{{ asset('assets/images/fact-counter-skillbar-img.png') }}" alt="" />
                        </div>
                        <!-- Fact Counter Skillbar End -->
                    </div>
                    <!-- Fact Counter Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- Fact Counter Content Start -->
                    <div class="fact-counter-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">some facts</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Key facts about our <span>payment expertise</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">
                                Our fintech expertise is backed by reliable payment infrastructure,
                                secure systems, and a strong commitment to seamless business transactions.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Fact Counter Box List Start -->
                        <div class="fact-counter-box-list">
                            <!-- Fact Counter Box Start -->
                            <div class="fact-counter-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-fact-counter-1.svg') }}" alt="" />
                                </div>

                                <div class="fact-counter-box-content">
                                    <h2><span class="counter">10</span>+</h2>
                                    <p>Years of service</p>
                                </div>
                            </div>
                            <!-- Fact Counter Box End -->

                            <!-- Fact Counter Box Start -->
                            <div class="fact-counter-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-fact-counter-2.svg') }}" alt="" />
                                </div>

                                <div class="fact-counter-box-content">
                                    <h2><span class="counter">99</span>%+</h2>
                                    <p>Transaction success rate</p>
                                </div>
                            </div>
                            <!-- Fact Counter Box End -->

                            <!-- Fact Counter Box Start -->
                            <div class="fact-counter-box">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon-fact-counter-3.svg') }}" alt="" />
                                </div>

                                <div class="fact-counter-box-content">
                                    <h2><span class="counter">50</span>+</h2>
                                    <p>Business partners</p>
                                </div>
                            </div>
                            <!-- Fact Counter Box End -->
                        </div>
                        <!-- Fact Counter Box List End -->

                        <!-- Fact Counter List Start -->
                        <div class="fact-counter-list wow fadeInUp" data-wow-delay="0.4s">
                            <ul>
                                <li>Secure payin and payout services</li>
                                <li>Reliable real-time transaction processing</li>
                            </ul>
                        </div>
                        <!-- Fact Counter List End -->
                    </div>
                    <!-- Fact Counter Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Some Fact Section End -->

    <!-- What We Do Section Start -->
    <div class="what-we-do">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- What We Do Content Start -->
                    <div class="what-we-do-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">what we do</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Simplifying digital payments <span>for businesses</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">
                                We provide secure fintech solutions that streamline payin,
                                payout, and transaction management for seamless business operations.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- What We Do List Start -->
                        <div class="what-we-do-list wow fadeInUp" data-wow-delay="0.4s">
                            <ul>
                                <li>secure payin integration</li>
                                <li>fast payout processing</li>
                                <li>real-time transaction tracking</li>
                                <li>fraud prevention solutions</li>
                            </ul>
                        </div>
                        <!-- What We Do List End -->

                        <!-- What We Do Button Start -->
                        <div class="what-we-do-btn wow fadeInUp" data-wow-delay="0.6s">
                            <a href="{{ route('contact') }}" class="btn-default">contact now</a>
                        </div>
                        <!-- What We Do Button End -->
                    </div>
                    <!-- What We Do Content End -->
                </div>

                <div class="col-lg-6">
                    <!-- What We Do Images Start -->
                    <div class="what-we-do-images">
                        <!-- What We Do Image 1 Start -->
                        <div class="what-do-we-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/what-we-do-img-1.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- What We Do Image 1 End -->

                        <!-- What We Do Image 2 Start -->
                        <div class="what-do-we-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/what-we-do-img-2.jpg') }}" alt="" />
                            </figure>
                        </div>
                        <!-- What We Do Image 2 End -->

                        <!-- Experience Counter Box Start -->
                        <div class="experience-counter-box">
                            <div class="experience-counter-no">
                                <h2><span class="counter">10</span>+</h2>
                            </div>
                            <div class="experience-counter-content">
                                <p>Years of fintech experience</p>
                            </div>
                        </div>
                        <!-- Experience Counter Box Start End -->
                    </div>
                    <!-- What We Do Images End -->
                </div>
            </div>
        </div>
    </div>
    <!-- What We Do Section End -->


    <!-- Our Pricing Section Start -->
    <!--<div class="our-pricing" id="pricing">-->
    <!--    <div class="container">-->
    <!--        <div class="row section-row align-items-center">-->
    <!--            <div class="col-lg-5">-->
                    <!-- Section Title Start -->
    <!--                <div class="section-title">-->
    <!--                    <h3 class="wow fadeInUp">pricing plan</h3>-->
    <!--                    <h2 class="text-anime-style-2" data-cursor="-opaque">-->
    <!--                        Flexible pricing plans for <span>digital payments</span>-->
    <!--                    </h2>-->
    <!--                </div>-->
                    <!-- Section Title End -->
    <!--            </div>-->

    <!--            <div class="col-lg-7">-->
                    <!-- Section Button Start -->
    <!--                <div class="section-btn wow fadeInUp" data-wow-delay="0.2s">-->
    <!--                    <a href="{{ route('contact') }}" class="btn-default">contact now</a>-->
    <!--                </div>-->
                    <!-- Section Button End -->
    <!--            </div>-->
    <!--        </div>-->

    <!--        <div class="row">-->
    <!--            <div class="col-lg-4 col-md-6">-->
                    <!-- Pricing Box Start -->
    <!--                <div class="pricing-box wow fadeInUp">-->
                        <!-- Pricing Header Start -->
    <!--                    <div class="pricing-header">-->
    <!--                        <h3>starter plan</h3>-->
    <!--                        <h2><sup>$</sup>29.00<sub>/per month</sub></h2>-->
    <!--                    </div>-->
                        <!-- Pricing Header End -->

                        <!-- Pricing Box Body Start -->
    <!--                    <div class="pricing-body">-->
    <!--                        <div class="pricing-list-title">-->
    <!--                            <h3>What's included?</h3>-->
    <!--                        </div>-->

    <!--                        <div class="pricing-list">-->
    <!--                            <ul>-->
    <!--                                <li>secure payin gateway access</li>-->
    <!--                                <li>basic payout support</li>-->
    <!--                                <li>transaction monitoring</li>-->
    <!--                                <li>email support assistance</li>-->
    <!--                            </ul>-->
    <!--                        </div>-->
    <!--                    </div>-->
                        <!-- Pricing Box Body End -->

    <!--                    <div class="pricing-btn">-->
    <!--                        <a href="#" class="btn-default btn-highlighted">Select this package</a>-->
    <!--                    </div>-->
    <!--                </div>-->
                    <!-- Pricing Box End -->
    <!--            </div>-->

    <!--            <div class="col-lg-4 col-md-6">-->
                    <!-- Pricing Box Start -->
    <!--                <div class="pricing-box highlighted-box wow fadeInUp" data-wow-delay="0.2s">-->
                        <!-- Pricing Header Start -->
    <!--                    <div class="pricing-header">-->
    <!--                        <h3>business plan</h3>-->
    <!--                        <h2><sup>$</sup>39.00<sub>/per month</sub></h2>-->
    <!--                    </div>-->
                        <!-- Pricing Header End -->

                        <!-- Pricing Box Body Start -->
    <!--                    <div class="pricing-body">-->
    <!--                        <div class="pricing-list-title">-->
    <!--                            <h3>What's included?</h3>-->
    <!--                        </div>-->

    <!--                        <div class="pricing-list">-->
    <!--                            <ul>-->
    <!--                                <li>advanced payin integration</li>-->
    <!--                                <li>fast payout settlements</li>-->
    <!--                                <li>real-time reporting dashboard</li>-->
    <!--                                <li>priority customer support</li>-->
    <!--                            </ul>-->
    <!--                        </div>-->
    <!--                    </div>-->
                        <!-- Pricing Box Body End -->

    <!--                    <div class="pricing-btn">-->
    <!--                        <a href="#" class="btn-default btn-highlighted">Select this package</a>-->
    <!--                    </div>-->
    <!--                </div>-->
                    <!-- Pricing Box End -->
    <!--            </div>-->

    <!--            <div class="col-lg-4 col-md-6">-->
                    <!-- Pricing Box Start -->
    <!--                <div class="pricing-box wow fadeInUp" data-wow-delay="0.4s">-->
                        <!-- Pricing Header Start -->
    <!--                    <div class="pricing-header">-->
    <!--                        <h3>enterprise plan</h3>-->
    <!--                        <h2><sup>$</sup>49.00<sub>/per month</sub></h2>-->
    <!--                    </div>-->
                        <!-- Pricing Header End -->

                        <!-- Pricing Box Body Start -->
    <!--                    <div class="pricing-body">-->
    <!--                        <div class="pricing-list-title">-->
    <!--                            <h3>What's included?</h3>-->
    <!--                        </div>-->

    <!--                        <div class="pricing-list">-->
    <!--                            <ul>-->
    <!--                                <li>custom payment solutions</li>-->
    <!--                                <li>instant settlement options</li>-->
    <!--                                <li>fraud detection tools</li>-->
    <!--                                <li>dedicated account manager</li>-->
    <!--                            </ul>-->
    <!--                        </div>-->
    <!--                    </div>-->
                        <!-- Pricing Box Body End -->

    <!--                    <div class="pricing-btn">-->
    <!--                        <a href="#" class="btn-default btn-highlighted">Select this package</a>-->
    <!--                    </div>-->
    <!--                </div>-->
                    <!-- Pricing Box End -->
    <!--            </div>-->

    <!--            <div class="col-lg-12">-->
                    <!-- Pricing Benefit List Start -->
    <!--                <div class="pricing-benefit-list wow fadeInUp" data-wow-delay="0.6s">-->
    <!--                    <ul>-->
    <!--                        <li>-->
    <!--                            <img src="{{ asset('assets/images/icon-pricing-benefit-1.svg') }}" alt="" />-->
    <!--                            Get 30 day free trial-->
    <!--                        </li>-->
    <!--                        <li>-->
    <!--                            <img src="{{ asset('assets/images/icon-pricing-benefit-2.svg') }}" alt="" />-->
    <!--                            No hidden transaction fees-->
    <!--                        </li>-->
    <!--                        <li>-->
    <!--                            <img src="{{ asset('assets/images/icon-pricing-benefit-3.svg') }}" alt="" />-->
    <!--                            Upgrade or cancel anytime-->
    <!--                        </li>-->
    <!--                    </ul>-->
    <!--                </div>-->
                    <!-- Pricing Benefit List End -->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- Our Pricing Section End -->

    <!-- Our FAQs Section Start-->
    <div class="our-faqs">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">faqs</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            Your most frequently asked <span>payment questions answered</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Button Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.2s">
                        <a href="#" class="btn-default">view all FAQs</a>
                    </div>
                    <!-- Section Button End -->
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Our FAQs Image Start -->
                    <div class="our-faqs-image">
                        <div class="our-faqs-img">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('assets/images/faqs-img.jpg') }}" alt="" />
                            </figure>
                        </div>

                        <div class="client-review-box">
                            <div class="client-review-box-content">
                                <p>
                                    100+ Clients
                                    <span><i class="fa-solid fa-star"></i> 5.0 (250 Reviews)</span>
                                </p>
                            </div>

                            <div class="client-review-images">
                                <div class="client-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('assets/images/satisfy-client-img-1.jpg') }}"
                                            alt="" />
                                    </figure>
                                </div>

                                <div class="client-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('assets/images/satisfy-client-img-2.jpg') }}"
                                            alt="" />
                                    </figure>
                                </div>

                                <div class="client-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('assets/images/satisfy-client-img-3.jpg') }}"
                                            alt="" />
                                    </figure>
                                </div>

                                <div class="client-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('assets/images/satisfy-client-img-4.jpg') }}"
                                            alt="" />
                                    </figure>
                                </div>

                                <div class="client-image">
                                    <figure class="image-anime">
                                        <img src="{{ asset('assets/images/satisfy-client-img-5.jpg') }}"
                                            alt="" />
                                    </figure>
                                </div>

                                <div class="client-image add-more">
                                    <p><span class="counter">30</span>+</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Our FAQs Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- Our FAQ Section Start -->
                    <div class="our-faq-section">
                        <div class="faq-accordion" id="faqaccordion">

                            <div class="accordion-item wow fadeInUp">
                                <h2 class="accordion-header" id="heading1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        What payment services do you provide?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1"
                                    data-bs-parent="#faqaccordion">
                                    <div class="accordion-body">
                                        <p>
                                            We offer secure payin, payout, API integration, and transaction monitoring
                                            solutions
                                            for businesses of all sizes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        How secure are your payment solutions?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="heading2"
                                    data-bs-parent="#faqaccordion">
                                    <div class="accordion-body">
                                        <p>
                                            Our payment systems use advanced encryption and fraud prevention tools to ensure
                                            every transaction is safe and reliable.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        How fast are payout settlements?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                                    data-bs-parent="#faqaccordion">
                                    <div class="accordion-body">
                                        <p>
                                            Our payout systems are designed for fast settlements, helping businesses receive
                                            funds quickly and efficiently.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                <h2 class="accordion-header" id="heading4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        Can your APIs integrate with our platform?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                                    data-bs-parent="#faqaccordion">
                                    <div class="accordion-body">
                                        <p>
                                            Yes, our APIs are designed for seamless integration with websites, apps, and
                                            enterprise systems.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                                <h2 class="accordion-header" id="heading5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                        Which businesses can use your services?
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                                    data-bs-parent="#faqaccordion">
                                    <div class="accordion-body">
                                        <p>
                                            Our fintech solutions are suitable for startups, e-commerce businesses,
                                            enterprises,
                                            and digital service providers.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Our FAQ Section End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our FAQs Section End-->

    <!-- Our Testimonial Section Start -->
  <div class="our-testimonial" id="testimonial">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <!-- Testimonial Content Start -->
                <div class="testimonial-content">
                    <!-- Section Title Start -->
                    <div class="section-title dark-section">
                        <h3 class="wow fadeInUp">our testimonial</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            1250+ clients trust <span>our fintech solutions</span>
                        </h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            With over 1,250 satisfied clients, our fintech payin and payout
                            solutions are trusted for fast transactions, secure processing,
                            and reliable business support.
                        </p>
                    </div>
                    <!-- Section Title End -->

                    <!-- Testimonial Button Start -->
                    <div class="testimonial-btn">
                        <a href="{{ route('contact') }}" class="btn-default">contact now</a>
                    </div>
                    <!-- Testimonial Button End -->
                </div>
                <!-- Testimonial Content End -->
            </div>

            <div class="col-lg-7">
                <!-- Testimonial Slider Box Start -->
                <div class="testimonial-slider-box">
                    <!-- Testimonial Slider Start -->
                    <div class="testimonial-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper" data-cursor-text="Drag">

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                        <div class="testimonial-header">
                                            <div class="customer-logo">
                                                <img src="{{ asset('assets/images/customer-logo.svg') }}" alt="" />
                                            </div>
                                            <div class="testimonial-quotes">
                                                <img src="{{ asset('assets/images/testimonial-quotes.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="testimonial-body">
                                            <p>
                                                "The payin services are smooth and reliable. We have
                                                experienced faster settlements and secure transactions,
                                                which has improved our business operations significantly."
                                            </p>
                                        </div>

                                        <div class="testimonial-author">
                                            <div class="author-image">
                                                <figure class="image-anime">
                                                    <img src="{{ asset('assets/images/author-1.jpg') }}" alt="" />
                                                </figure>
                                            </div>
                                            <div class="author-content">
                                                <h3>Rahul S. / <span>Business Owner</span></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                        <div class="testimonial-header">
                                            <div class="customer-logo">
                                                <img src="{{ asset('assets/images/customer-logo.svg') }}" alt="" />
                                            </div>
                                            <div class="testimonial-quotes">
                                                <img src="{{ asset('assets/images/testimonial-quotes.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="testimonial-body">
                                            <p>
                                                "Their payout solutions helped us automate vendor
                                                payments efficiently. The platform is secure,
                                                transparent, and easy to integrate."
                                            </p>
                                        </div>

                                        <div class="testimonial-author">
                                            <div class="author-image">
                                                <figure class="image-anime">
                                                    <img src="{{ asset('assets/images/author-2.jpg') }}" alt="" />
                                                </figure>
                                            </div>
                                            <div class="author-content">
                                                <h3>Neha P. / <span>Finance Manager</span></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                        <div class="testimonial-header">
                                            <div class="customer-logo">
                                                <img src="{{ asset('assets/images/customer-logo.svg') }}" alt="" />
                                            </div>
                                            <div class="testimonial-quotes">
                                                <img src="{{ asset('assets/images/testimonial-quotes.svg') }}" alt="" />
                                            </div>
                                        </div>

                                        <div class="testimonial-body">
                                            <p>
                                                "Excellent fintech support with dependable payment
                                                solutions. Their system has made managing collections
                                                and disbursements effortless for our team."
                                            </p>
                                        </div>

                                        <div class="testimonial-author">
                                            <div class="author-image">
                                                <figure class="image-anime">
                                                    <img src="{{ asset('assets/images/author-3.jpg') }}" alt="" />
                                                </figure>
                                            </div>
                                            <div class="author-content">
                                                <h3>Amit K. / <span>Accounts Head</span></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->

                            </div>
                            <div class="testimonial-pagination"></div>
                        </div>
                    </div>
                    <!-- Testimonial Slider End -->

                    <!-- Customer Rating Boxes Start -->
                    <div class="customer-rating-boxes">
                        <div class="customer-rating-box">
                            <div class="customer-rating-image">
                                <img src="{{ asset('assets/images/icon-google.svg') }}" alt="" />
                            </div>
                            <div class="customer-rating-content">
                                <p>google rating</p>
                                <div class="customer-rating-counter">
                                    <h3><span class="counter">5.0</span></h3>
                                    <div class="customer-rating-star">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="customer-rating-box">
                            <div class="customer-rating-counter">
                                <p><span class="counter">5.0</span> rated</p>
                            </div>
                            <div class="customer-rating-star-box">
                                <div class="customer-rating-star">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <div class="star-rating-img">
                                    <img src="{{ asset('assets/images/customer-rating-img.svg') }}" alt="" />
                                </div>
                            </div>
                        </div>

                        <div class="customer-rating-box customer-rating-content">
                            <p>
                                Total rating <span class="counter">5.0</span> based on 1250+ reviews
                            </p>
                        </div>
                    </div>
                    <!-- Customer Rating Boxes End -->
                </div>
                <!-- Testimonial Slider Box End -->
            </div>
        </div>
    </div>
</div>
@endsection

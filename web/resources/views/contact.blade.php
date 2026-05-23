@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-2" data-cursor="-opaque">Contact Fintech Support</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="./">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">contact us</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-contact-us">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-item wow fadeInUp">
                    <div class="contact-info-img">
                        <figure class="image-anime">
                            <img src="{{ asset('assets/images/contact1.jpg') }}" alt="">
                        </figure>
                    </div>
                    <div class="contact-info-body">
                        <div class="icon-box">
                            <img src="{{ asset('assets/images/icon-phone.svg') }}" alt="">
                        </div>
                        <div class="contact-info-content">
                            <h3>24/7 Customer Support</h3>
                            <p>+91 8052972715</p>
                            <!--<p>+91 91234 56789</p>-->
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="contact-info-img">
                        <figure class="image-anime">
                            <img src="{{ asset('assets/images/contact2.png') }}" alt="" class="img-fluid">
                        </figure>
                    </div>
                    <div class="contact-info-body">
                        <div class="icon-box">
                            <img src="{{ asset('assets/images/icon-mail.svg') }}" alt="">
                        </div>
                        <div class="contact-info-content">
                            <h3>Email Assistance</h3>
                            <p>info@tejopay.com</p>
                            <!--<p>help@fintechpay.com</p>-->
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="contact-info-img">
                        <figure class="image-anime">
                            <img src="{{ asset('assets/images/contact3.png') }}" alt="" class="img-fluid">
                        </figure>
                    </div>
                    <div class="contact-info-body">
                        <div class="icon-box">
                            <img src="{{ asset('assets/images/icon-location.svg') }}" alt="">
                        </div>
                        <div class="contact-info-content">
                            <h3>Head Office</h3>
                            <p>73, Singhpur, Bhanipur, Satan Purwa, Amethi, Uttar Pradesh, 229135</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="contact-form-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <div class="contact-form-img">
                    <figure class="image-anime reveal">
                        <img src="{{ asset('assets/images/contact-img.jpg') }}" alt="">
                    </figure>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="section-title">
                    <h3 class="wow fadeInUp">Contact Us</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">Let's Talk About <span>Your Payments</span></h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">
                        Need help with digital payments, merchant onboarding, API integration, or transaction support?
                        Our fintech experts are here to assist you every step of the way.
                    </p>
                </div>

                <div class="contact-form">
                    <form id="contactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.4s">
                        <div class="row">

                            <div class="form-group col-md-6 mb-4">
                                <input type="text" name="fname" class="form-control" id="fname" placeholder="First name" required>
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="text" name="lname" class="form-control" id="lname" placeholder="Last name" required>
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone number" required>
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="email" name="email" class="form-control" id="email" placeholder="Email address" required>
                            </div>

                            <div class="form-group col-md-12 mb-5">
                                <textarea name="message" class="form-control" id="message" rows="4" placeholder="Tell us how we can help"></textarea>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn-default">Send Request</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="google-map">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="google-map-iframe">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3569.692152899491!2d81.42807047521048!3d26.530023576877394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bb50074e3223d%3A0x4c6a0c6b4e1277a3!2sSatan%20purwa%20amethi!5e0!3m2!1sen!2sin!4v1777286952511!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
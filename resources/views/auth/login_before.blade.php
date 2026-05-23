<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SignIn&SignUp</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('auth/style.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="{{ asset('bower_components/jquery/dist/jquery.min.js') }}"></script>
    <style>
        body
        {
            overflow: hidden !important;
        }
        .sign-up-form
        {
            /* border:2px solid red; */
            /* margin: 2rem 2rem; */
            /* max-height: 95%; */
            /* padding-top: 3.5rem; */
            padding-bottom: 3.5rem;
            /* padding-right: 2.5rem; */
        }
        /* Original Base Styles */
        .input-field {
            margin-bottom: 25px;
            position: relative;
            /* Added for password toggle positioning */
        }

        span.help-block {
            color: red;
            min-width: 360px;
        }

        /* Password Toggle Button Styles */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            z-index: 2;
        }

        .password-toggle i {
            color: #666;
            font-size: 16px;
        }

        /* Original Number Input Styling */
        input[type="number"]:not([name="mobile"]) {
            border: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.525);
            background: rgb(211, 228, 234);
            height: 60px;
            width: 60px;
        }

        /* Remove Spinner Buttons */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"]:not([name="mobile"]) {
            -moz-appearance: textfield;
        }

        input[type="number"]:focus:not([name="mobile"]) {
            outline: none;
            background: rgba(101, 171, 167, 0.119);
            border: none;
            box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.545);
        }

        /* Original Typography */
        .title {
            font-weight: 300;
            padding: 15px 0;
            font-size: 45px;
        }

        .otp_timer {
            padding: 40px 0 20px 0;
            font-weight: 300;
            font-size: 20px;
            color: rgba(0, 0, 0, 0.837);
        }

        /* Original Toast Styling */
        .toast-popup {
            border-radius: 8px !important;
            box-shadow: none !important;
        }

        .toast-title {
            font-size: 1.1em !important;
            font-weight: 600 !important;
        }

        .toast-content {
            font-size: 0.9em !important;
        }

        .toast-icon {
            font-size: 1.5em !important;
        }

        /* Original Loader Overlay */
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        /* Original Dual Ring Loader */
        .dual-ring {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-bottom: 8px solid #3498db;
            animation: dual-spin 1.2s linear infinite;
        }

        @keyframes dual-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
        .footer {
    background: linear-gradient(135deg, #3863ff00 0%,#3863ff00 1%,#3863ff00 2%, #24427d 100%);
    color: #fff;
    z-index: 9999;
    padding: 0.4rem 0;
    position: fixed;
    bottom: 0;
    width: 100%;
    /* box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1); */
}

.footer-content {
    max-width: 1500px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 2rem;
}

.footer-logo {
    flex: 1;
    min-width: 200px;
}

.footer-logo h2 {
    font-size: 1.8rem;
    font-weight: 700;
    background: linear-gradient(45deg, #ff4141, #fa9660);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 0.5rem;
}

.footer-logo p {
    color: #0b8ef9;
    font-size: 0.9rem;
    line-height: 1.5;
}

.footer-links {
    display: flex;
    gap: 2rem;
    align-items: center;
}

.footer-links a {
    color: #e0f1ff;
    text-decoration: none;
    font-size: 0.95rem;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    transition: all 0.3s ease;
    position: relative;
}

.footer-links a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: linear-gradient(45deg, #3b82f6, #60a5fa);
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.footer-links a:hover {
    color: #60a5fa;
}

.footer-links a:hover::after {
    width: 80%;
}

.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    margin-top: 2rem;
    border-top: 1px solid #374151;
    color: #9ca3af;
    font-size: 0.9rem;
}

/* Responsive design */
@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }

    .footer-links {
        flex-direction: column;
        gap: 1rem;
    }

    .footer-logo {
        margin-bottom: 1rem;
    }
}
    </style>
</head>

<body>
    <div class="loader-overlay" id="dualRingLoader">
        <div class="dual-ring"></div>
    </div>

    <div class="container">
        <div class="forms-container">
            <div class="signin-signup">
                <!-- Sign In Form -->
                <form id="login-form" class="mobilehide sign-in-form" action="{{ url('/sendOtp') }}" method="POST"
                    role="add-login">
                    <h2 class="title">Sign In</h2>
                    @csrf
                    @if ($errors->has('message'))
                        <div class="help-block form-text with-errors form-control-feedback" role="alert">
                            {{ $errors->first('message') }}</div>
                    @endif
                    @if (Session::has('status'))
                        <div class="alert alert-success" role="alert">{{ Session::get('status') }}</div>
                    @endif
                    <input type="hidden" name="message" />

                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input class="form-control" id="user_email" name="email" value="{{ old('email') }}"
                            placeholder="Enter your E-Mail Address" type="email">
                        @if ($errors->has('email'))
                            <div class="help-block form-text with-errors form-control-feedback" role="alert">
                                {{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input class="form-control" placeholder="Enter your Password" value="{{ old('password') }}"
                            name="password" type="password">
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="far fa-eye"></i>
                        </button>
                        @if ($errors->has('password'))
                            <div class="help-block form-text with-errors form-control-feedback" role="alert">
                                {{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <button name="login-submit" id="login-submit" tabindex="4" class="btn solid btn-info"
                        data-request="ajax-submit" data-target='[role="add-login"]' type="submit">Log In</button>

                    <br>
                    <a href="{{ route('password.request') }}" class="forgot-password-link">Forgot Password?</a>

                    <p class="social-text">Or Sign in with social platforms</p>
                    <div class="social-media">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-google"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </form>

                <!-- Sign Up Form -->
                <form action="{{ url('signUp') }}" method="POST" role="signUpForm" id="signUpForm"
                    class="sign-up-form">
                    @csrf
                    {{-- <h2 class="title">Sign Up</h2> --}}

                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input class="form-control" name="first_name" value="{{ old('first_name') }}"
                            placeholder="Enter first name" type="text" required>
                        @if ($errors->has('first_name'))
                            <div class="help-block form-text with-errors form-control-feedback" role="alert">
                                {{ $errors->first('first_name') }}</div>
                        @endif
                    </div>

                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input class="form-control" name="last_name" value="{{ old('last_name') }}"
                            placeholder="Enter last name" type="text" required>
                        @if ($errors->has('last_name'))
                            <div class="help-block form-text with-errors form-control-feedback" role="alert">
                                {{ $errors->first('last_name') }}</div>
                        @endif
                    </div>

                    <div class="input-field"
                        style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 15px; padding: 8px 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <i class="fas fa-mobile" style=""></i>
                        <input class="form-control" oninput="checkMobileLength(this)"
                            onkeypress="return event.charCode>=48 && event.charCode<=57" placeholder="Mobile No."
                            pattern="[0-9]*" maxlength="10" min="0" value="{{ old('mobile') }}"
                            name="mobile" type="number" id="mobile"
                            style="flex: 1 1 0%; border: none; outline: none; padding: 8px 0px; font-size: 15px; background: transparent;">
                        <button onclick="verifyMobile(this)"
                            style="
                                margin-left: 30px;
                                padding: 10px 20px;
                                background: linear-gradient(135deg, rgb(59, 130, 246), rgb(29, 78, 216));
                                color: white;
                                border: none;
                                border-radius: 6px;
                                font-weight: 500;
                                cursor: pointer;
                                transition: 0.3s;
                                box-shadow: rgba(37, 99, 235, 0.25) 0px 4px 8px;
                                white-space: nowrap;
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                min-width: 100px;
                                justify-content: center;
                            "
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(37, 99, 235, 0.25)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(37, 99, 235, 0.15)'">
                            <i class="fas fa-check-circle" style="font-size: 14px; color: white;"></i>
                            <span>Verify</span>
                        </button>
                        @if ($errors->has('mobile'))
                            <div class="help-block form-text with-errors form-control-feedback"
                                style="position: absolute; bottom: -20px; left: 40px; color: #ef4444; font-size: 12px;"
                                role="alert">
                                {{ $errors->first('mobile') }}
                            </div>
                        @endif
                    </div>

                    <div class="input-field"
                        style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 15px; padding: 8px 12px;   box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <i class="fas fa-envelope" style=""></i>
                        <input class="form-control" placeholder="Enter email" value="" name="email"
                            type="email" id="email"
                            style="flex: 1 1 0%;border: none;outline: none;padding: 8px 0px;font-size: 15px;background: transparent;">
                        <button onclick="verifyEmail(this)"
                            style="margin-left: 30px; padding: 10px 20px; background: linear-gradient(135deg, rgb(59, 130, 246), rgb(29, 78, 216)); color: white; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; transition: 0.3s; box-shadow: rgba(37, 99, 235, 0.25) 0px 4px 8px; white-space: nowrap; display: flex; align-items: center; gap: 8px; min-width: 100px; justify-content: center; transform: translateY(-2px); opacity: 1;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(37, 99, 235, 0.25)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(37, 99, 235, 0.15)'">
                            <i class="fas fa-check-circle" style="font-size: 14px; color: white;"></i>
                            <span>Verify</span>
                        </button>
                    </div>



                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input class="form-control" placeholder="Password" value="{{ old('password') }}"
                            name="password" type="password">
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="far fa-eye"></i>
                        </button>
                        @if ($errors->has('password'))
                            <div class="help-block form-text with-errors form-control-feedback" role="alert">
                                {{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input class="form-control" name="confirm_password" value="{{ old('confirm_password') }}"
                            placeholder="Confirm Password" type="password">
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="far fa-eye"></i>
                        </button>
                        @if ($errors->has('confirm_password'))
                            <div class="help-block form-text with-errors form-control-feedback" role="alert">
                                {{ $errors->first('confirm_password') }}</div>
                        @endif
                    </div>

                    <button type="button" data-request="ajax-submit" data-target='[role="signUpForm"]'
                        value="Sign Up" class="btn solid">Sign Up</button>

                    <p class="social-text">Or Sign up with social platforms</p>
                    <div class="social-media">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-google"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </form>

                <!-- OTP Verification Form -->
                <form id="Verify-otp" action="{{ url('verifyotp') }}" method="POST" style="display:none"
                    role="Verify-otp" class="forgot-password-form showotpform">
                    @csrf
                    <h2 class="title">Enter OTP</h2>

                    <div class="otp-input-container">
                        <input type="number" name="otp[]" maxlength="1" class="otp-input" id="digit1"
                            oninput="handleOtpInput(this, 'digit2')" autofocus>
                        <input type="number" name="otp[]" maxlength="1" class="otp-input" id="digit2"
                            oninput="handleOtpInput(this, 'digit3')">
                        <input type="number" name="otp[]" maxlength="1" class="otp-input" id="digit3"
                            oninput="handleOtpInput(this, 'digit4')">
                        <input type="number" name="otp[]" maxlength="1" class="otp-input" id="digit4"
                            oninput="handleOtpInput(this, 'digit5')">
                        <input type="number" name="otp[]" maxlength="1" class="otp-input" id="digit5"
                            oninput="handleOtpInput(this, 'digit6')">
                        <input type="number" name="otp[]" maxlength="1" class="otp-input" id="digit6"
                            oninput="handleOtpInput(this, null)">

                        <input type="hidden" name="user_id" class="otp-input form-control" id="encrypt_user_id" />
                        <span class="@if ($errors->first('otp')) help-block @endif"
                            id="help-block">{{ $errors->first('otp') }}</span>
                        <div class="pre-icon os-icon os-icon-user-male-circle"></div>
                    </div>

                    <h5 class="otp_timer">Your OTP is valid for</h5>
                    <p id="countdown"></p>

                    <button type="submit" name="verifyotp-submit" id="verifyotp-submit" tabindex="4"
                        class="btn solid btn-info" data-request="ajax-submit"
                        data-target='[role="Verify-otp"]'>Verify OTP</button>
                </form>
            </div>
        </div>

        <!-- Panels Container -->
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h1>Welcome To <span style="color: rgb(255, 92, 92);">RafiFintech</span></h1>
                    <br><br><br><br>
                    <h3>New here?</h3>
                    <br>
                    <p>Come and Join us & Grow your business</p>
                    <br>
                    <button class="btn transparent" id="sign-up-btn">Sign Up</button>
                </div>
                <img src="./img/log.svg" class="image" alt="">
            </div>

            <div class="panel right-panel">
                <div class="content">
                    <h1>Welcome To <span style="color: rgb(255, 92, 92);">RafiFintech</span></h1>
                    <br><br><br><br>
                    <h3>One of us?</h3>
                    <p>To keep connected with us please login with your personal information by username and password.
                    </p>
                    <br>
                    <button class="btn transparent" id="sign-in-btn">Sign In</button>
                </div>
                <img src="./img/register.svg" class="image" alt="">
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                {{-- <h2>RafiFintech</h2> --}}
                <p>&copy; 2025 RafiFintech. All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="/refund">Refund Policy</a>
                <a href="/privacy">Privacy Policy</a>
                <a href="/terms-conditions">Terms & Conditions</a>
            </div>
        </div>
        {{-- <div class="footer-bottom">
            <p>&copy; 2024 Your Brand. All rights reserved.</p>
        </div> --}}
    </footer>
    <!-- Scripts -->
    <script>
        let resendCount = 0; // Track the number of resends
        const maxResends = 3; // Maximum allowed resends

        // Function to observe style changes
        function observeStyleChange(element, callback) {
            const observer = new MutationObserver(() => {
                const style = window.getComputedStyle(element);
                if (style.display !== 'none') {
                    callback();
                }
            });

            observer.observe(element, {
                attributes: true,
                attributeFilter: ['style']
            });
        }

        // Function to call timeout API
        async function callTimeoutApi() {
            try {
                const response = await fetch('/timeout', {
                    method: 'GET'
                });
                if (response.ok) {
                    console.log('Timeout API called successfully');
                    showResendSwal();
                } else {
                    console.error('Timeout API failed');
                }
            } catch (error) {
                console.error('Error in timeout API:', error);
            }
        }

        // Function to show resend Swal
        function showResendSwal() {
            if (resendCount < maxResends) {
                Swal.fire({
                    title: 'Resend OTP?',
                    text: 'Do you want to resend the OTP?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, resend it!',
                    cancelButtonText: 'No',
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        resendCount++;
                        await callResendApi();
                    }
                });
            } else {
                Swal.fire({
                    title: 'Max Resend Limit Reached',
                    text: 'You have reached the maximum resend limit.',
                    icon: 'warning',
                });
                location.reload(true);
            }
        }

        // Function to call resend API
        async function callResendApi() {
            try {
                const response = await fetch('/resend', {
                    method: 'GET'
                });
                if (response.ok) {
                    console.log('Resend API called successfully');
                    Swal.fire({
                        title: 'OTP Resent',
                        text: 'A new OTP has been sent to your email/phone.',
                        icon: 'success',
                    });
                    startResendTimer(60);
                } else {
                    console.error('Resend API failed');
                }
            } catch (error) {
                console.error('Error in resend API:', error);
            }
        }

        // Start the timer
        function startResendTimer(duration) {
            const display = document.querySelector('#countdown');
            let timer = duration;
            const interval = setInterval(() => {
                const minutes = String(Math.floor(timer / 60)).padStart(2, '0');
                const seconds = String(timer % 60).padStart(2, '0');
                display.textContent = `${minutes}:${seconds}`;
                if (--timer < 0) {
                    clearInterval(interval);
                    callTimeoutApi();
                }
            }, 1000);
        }

        // Observe changes in Verify-otp form
        document.addEventListener('DOMContentLoaded', () => {
            const verifyOtpForm = document.getElementById('Verify-otp');
            observeStyleChange(verifyOtpForm, () => {
                console.log('Verify-otp form is now visible.');
                startResendTimer(60); // Start a 60-second timer
            });
        });

        // Handle page loading
        window.addEventListener('load', () => {
            hideDualRingLoader();
        });

        // Show and hide loader functions
        function showDualRingLoader() {
            document.getElementById('dualRingLoader').style.display = 'flex';
        }

        function hideDualRingLoader() {
            document.getElementById('dualRingLoader').style.display = 'none';
        }
    </script>

    {{-- ---------------------------------------------Mobile and email verificiation script ----------------------- --}}


    <script>
        const verificationSystem = {
            verifiedCount: 0,
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
            signUpButton: document.querySelector('button[type="button"][value="Sign Up"]'),

            init() {
                // Initialize sign up button state
                this.signUpButton.disabled = true;
                this.signUpButton.style.backgroundColor = '#6c757d';

                // Add mobile input restriction
                document.querySelector('input[name="mobile"]').addEventListener('keypress', (event) => {
                    if (event.charCode < 48 || event.charCode > 57) {
                        event.preventDefault();
                    }
                });
            },

            async makeRequest(url, data) {
                return fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify(data)
                });
            },

            updateButtonState(button, state) {
                const states = {
                    loading: {
                        html: '<i class="fas fa-spinner fa-spin" style="font-size: 14px;color:white;"></i><span>Verifying...</span>',
                        background: 'linear-gradient(135deg, #3b82f6, #1d4ed8)',
                        disabled: true,
                        opacity: '0.8'
                    },
                    success: {
                        html: '<i class="fas fa-check" style="font-size: 14px;color:white;"></i><span>Verified</span>',
                        background: 'linear-gradient(135deg, #22c55e, #16a34a)',
                        disabled: true,
                        opacity: '1'
                    },
                    error: {
                        html: '<i class="fas fa-times" style="font-size: 14px;color:white;"></i><span>Failed</span>',
                        background: 'linear-gradient(135deg, #ef4444, #dc2626)',
                        disabled: false,
                        opacity: '1'
                    }
                };

                const newState = states[state];
                button.innerHTML = newState.html;
                button.style.background = newState.background;
                button.style.opacity = newState.opacity;
                button.disabled = newState.disabled;
            },

            async handleOtpVerification(type, contactInfo, button) {
                const result = await Swal.fire({
                    title: 'Enter OTP',
                    input: 'text',
                    inputLabel: `Please enter the OTP sent to your ${type}`,
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    showLoaderOnConfirm: true,
                    preConfirm: async (otp) => {
                        try {
                            const response = await this.makeRequest(
                                type === 'email' ? '/checkEmailOtp' : '/checkNumberOtp',
                                type === 'email' ? {
                                    email: contactInfo,
                                    otp
                                } : {
                                    mobile: contactInfo,
                                    otp
                                }
                            );
                            const data = await response.json();

                            if (data.status === true) {
                                this.verifiedCount++;
                                const input = type === 'email' ?
                                    button.parentElement.querySelector('input[type="email"]') :
                                    button.parentElement.querySelector('input[name="mobile"]');
                                input.readOnly = true;
                                input.style.backgroundColor = '#f3f4f6';

                                this.updateButtonState(button, 'success');
                                if (this.verifiedCount === 2) {
                                    this.signUpButton.disabled = false;
                                    this.signUpButton.style.backgroundColor = '#007bff';
                                }
                                return true;
                            }
                            throw new Error('Invalid OTP');
                        } catch (error) {
                            this.updateButtonState(button, 'error');
                            return false;
                        }
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                });

                if (result.isConfirmed && result.value === true) {
                    await Swal.fire('Success!', 'OTP verified successfully!', 'success');
                } else {
                    this.updateButtonState(button, 'error');
                }
            },

            validateEmail(email) {
                return email && email.includes('@');
            },

            validateMobile(mobile) {
                return mobile && mobile.length === 10;
            },

            showMobileError(button, message) {
                const parentElement = button.parentElement;
                let errorDiv = parentElement.querySelector('.help-block');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'help-block form-text with-errors form-control-feedback';
                    errorDiv.style.cssText =
                        'position: absolute; bottom: -20px; left: 40px; color: #ef4444; font-size: 12px;';
                    parentElement.appendChild(errorDiv);
                }
                errorDiv.textContent = message;
            }
        };

        // Initialize the verification system
        verificationSystem.init();

        // Email verification function
        async function verifyEmail(button) {
            const emailInput = button.parentElement.querySelector('input[type="email"]');
            const email = emailInput.value;

            if (!verificationSystem.validateEmail(email)) {
                emailInput.style.border = '1px solid #ef4444';
                return;
            }

            verificationSystem.updateButtonState(button, 'loading');

            try {
                const response = await verificationSystem.makeRequest('/verifyEmail', {
                    email
                });
                const data = await response.json();

                if (response.ok && data.status === true) {
                    await verificationSystem.handleOtpVerification('email', email, button);
                } else {
                    verificationSystem.updateButtonState(button, 'error');
                    // No Swal alert for failed status
                    Swal.fire({
                        icon: 'error', // Use 'error', 'success', 'info', or 'warning' as needed
                        title: 'Email already registered',
                        toast: true,
                        position: 'top-end', // Position can be 'top', 'top-start', 'top-end', 'bottom', etc.
                        showConfirmButton: false,
                        timer: 3000, // Display time in milliseconds
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer);
                            toast.addEventListener('mouseleave', Swal.resumeTimer);
                        }
                    });

                }
            } catch (error) {
                verificationSystem.updateButtonState(button, 'error');
                Swal.fire('Error', 'An error occurred while verifying the email address.', 'error');
            }
        }

        // Mobile verification function
        async function verifyMobile(button) {
            const mobileInput = button.parentElement.querySelector('input[name="mobile"]');
            const mobile = mobileInput.value;

            if (!verificationSystem.validateMobile(mobile)) {
                mobileInput.style.border = '1px solid #ef4444';
                verificationSystem.showMobileError(button, 'Please enter a valid 10-digit mobile number');
                return;
            }

            verificationSystem.updateButtonState(button, 'loading');

            try {
                const response = await verificationSystem.makeRequest('/verifyNumber', {
                    mobile
                });
                const data = await response.json();

                if (response.ok && data.status === true) {
                    await verificationSystem.handleOtpVerification('mobile', mobile, button);
                } else {
                    verificationSystem.updateButtonState(button, 'error');
                    // No Swal alert for failed status
                    Swal.fire({
                        icon: 'error', // Use 'error', 'success', 'info', or 'warning' as needed
                        title: 'Number already registered',
                        toast: true,
                        position: 'top-end', // Position can be 'top', 'top-start', 'top-end', 'bottom', etc.
                        showConfirmButton: false,
                        timer: 3000, // Display time in milliseconds
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer);
                            toast.addEventListener('mouseleave', Swal.resumeTimer);
                        }
                    });

                }
            } catch (error) {
                verificationSystem.updateButtonState(button, 'error');
                Swal.fire('Error', 'An error occurred while verifying the mobile number.', 'error');
            }
        }

        // Mobile input length checker
        function checkMobileLength(input) {
            input.value = input.value.replace(/[^0-9]/g, '');
            if (input.value.length > 10) {
                input.value = input.value.slice(0, 10);
            }
        }


        function handleOtpInput(currentInput, nextInputId) {
            // Allow only a single digit
            if (currentInput.value.length > 1) {
                currentInput.value = currentInput.value.slice(0, 1);
            }

            // Move to the next input if it's filled and there's a next input
            if (currentInput.value.length === 1 && nextInputId) {
                document.getElementById(nextInputId).focus();
            }

            // Check if all inputs are filled
            const otpInputs = document.querySelectorAll(".otp-input");
            const allFilled = Array.from(otpInputs).every(input => input.value.trim() !== "");

            if (allFilled) {
                // Gather the OTP value
                const otp = Array.from(otpInputs).map(input => input.value).join("");

                // Call the API with the OTP
                // verifyOtp(otp);
                document.getElementById("verifyotp-submit").click();
            }
        }
    </script>
    <!-- Original Script Imports -->
    <script src="{{ asset('auth/app.js') }}"></script>
    <script src="{{ asset('bower_components/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>

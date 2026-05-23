<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RedWell</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Notify.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/styles/metro/notify-metro.min.css" />
    <!-- Material Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'space': ['Space Grotesk', 'sans-serif'],
                        'sans': ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Unbounded:wght@200..900&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            overflow: hidden;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        
        * {
            font-family: "Quicksand", sans-serif;
            font-optical-sizing: auto;
            font-weight: 500;
            font-style: normal;
        }

        .quicksand {
            /* font-family: "Quicksand", sans-serif;
            font-optical-sizing: auto;
            font-weight: bolder;
            font-style: normal;
            padding: 15px 0; */
            /* font-family: "Shadows Into Light", cursive;
  font-weight: 400;
  font-style: normal; */
            font-family: "Unbounded", sans-serif;
            font-optical-sizing: auto;
            font-weight: 200;
            font-style: normal;
            padding: 15px 0px;
        }

        .form-input {
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #000;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.3);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(0, 0, 0, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(0, 0, 0, 0);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        .form-container {
            transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
        }

        .form-hidden {
            opacity: 0;
            /* transform: translateZ(20px); */
            position: absolute;
            pointer-events: none;
            display: none;

            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .form-visible {
            opacity: 1;
            /* transform: translateZ(0); */

            position: relative;
            display: block;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .info-section {
            clip-path: polygon(0% 0, 100% 0, 100% 100%, 0 100%);
            position: relative;
            /* width: 80%; */
            overflow: hidden;

        }

        .info-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.7) 100%);
            z-index: -1;
        }

        .grid-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 20px 20px;
            z-index: -1;
        }

        /* Custom scrollbar for form section */
        .scrollable-form {
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
            max-height: 100vh;
            padding-right: 5px;
        }

        .scrollable-form::-webkit-scrollbar {
            width: 4px;
        }

        .scrollable-form::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .scrollable-form::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .scrollable-form::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Animated gradient button */
        .gradient-btn {
            background: linear-gradient(90deg, #22C55E 0%, #16A34A 100%);
            background-size: 200% 100%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Floating elements animation */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .float-animation-delayed {
            animation: float 6s ease-in-out infinite;
            animation-delay: 2s;
        }
    </style>
</head>

<body class="bg-gray-50">
    
    <div class="h-screen flex items-center justify-center">
        <div class="w-full max-w-6xl h-screen flex flex-row overflow-hidden shadow-2xl">
            <!-- Form Section -->
            <div class="w-full md:w-6/12 bg-white flex flex-col justify-between scrollable-form py-6 px-8 md:py-8 md:px-10">
                <div class="mb-6">
                    <!-- Logo -->
                    <div class="mb-2">
                        <h2 class="quicksand text-gray-800 text-5xl mb-1">TEJO<span class="text-green-500 quicksand" style="color:#871919 !important;">PAY</span></h2>
                        <p class="text-xs tracking-widest uppercase text-gray-500 font-space">Secure • Fast • Reliable</p>
                    </div>
                </div>

                <!-- Sign Up Form -->
                <div id="signupFormContainer" class="form-container form-hidden">
                    <h2 class="text-xl font-semibold mb-5 text-black">Create your account</h2>

                    <form id="signupForm">
                        <div class="mb-4 relative">
                            <div class="flex items-center border border-gray-300 bg-gray-50 rounded-md">
                                <span class="pl-3 pr-2 text-gray-500">
                                    <i class="material-icons text-sm">person</i>
                                </span>
                                <input type="text" id="fullName" placeholder="Full Name" 
                                    class="w-full p-2.5 bg-gray-50 focus:outline-none rounded-md">
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden" id="fullNameError">Please enter your full name</p>
                        </div>

                        <div class="mb-4 relative">
                            <div class="flex items-center border border-gray-300 bg-gray-50 rounded-md">
                                <span class="pl-3 pr-2 text-gray-500">
                                    <i class="material-icons text-sm">email</i>
                                </span>
                                <input type="email" id="signupEmail" placeholder="Email Address"
                                    class="w-full p-2.5 bg-gray-50 focus:outline-none rounded-md">
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden" id="signupEmailError">Please enter a valid email address</p>
                        </div>

                        <div class="mb-4 relative">
                            <div class="flex items-center border border-gray-300 bg-gray-50 rounded-md">
                                <span class="pl-3 pr-2 text-gray-500">
                                    <i class="material-icons text-sm">lock</i>
                                </span>
                                <input type="password" id="signupPassword" placeholder="Password"
                                    class="w-full p-2.5 bg-gray-50 focus:outline-none rounded-md">
                                <button type="button" class="pr-3" id="toggleSignupPassword">
                                    <i class="material-icons text-gray-500">visibility_off</i>
                                </button>
                            </div>
                            <!-- <div class="h-1 bg-gray-200 mt-2 rounded-full">
                                <div class="h-full bg-green-500 rounded-full" id="passwordStrength" style="width: 0%;"></div>
                            </div>
                            <p class="text-gray-500 text-xs mt-1" id="passwordHint">Password must be at least 8 characters</p> -->
                        </div>

                        <div class="mb-4 relative">
                            <div class="flex items-center border border-gray-300 bg-gray-50 rounded-md">
                                <span class="pl-3 pr-2 text-gray-500">
                                    <i class="material-icons text-sm">lock_outline</i>
                                </span>
                                <input type="password" id="confirmPassword" placeholder="Confirm Password"
                                    class="w-full p-2.5 bg-gray-50 focus:outline-none rounded-md">
                                <button type="button" class="pr-3" id="toggleConfirmPassword">
                                    <i class="material-icons text-gray-500">visibility_off</i>
                                </button>
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden" id="confirmPasswordError">Passwords do not match</p>
                        </div>

                        <div class="mb-5">
                            <label class="flex items-center">
                                <input type="checkbox" id="terms" checked class="mr-2 h-4 w-4 accent-green-500">
                                <span class="text-sm text-gray-600">
                                    I agree to the <a href="#" class="text-green-600 hover:underline" id="termsLink" style="color: #871919 !important;">Terms of Service</a> and
                                    <a href="#" class="text-green-600 hover:underline" style="color: #871919 !important;">Privacy Policy</a>
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="w-full gradient-btn text-white p-2.5 flex items-center justify-center rounded-md"  style="Background: #871919 !important;">
                            Create Account
                            <i class="material-icons ml-2">arrow_forward</i>
                        </button>

                        <div class="text-center mt-5">
                            <p class="text-sm text-gray-600">Already have an account? <a href="#" class="text-green-600 hover:underline" id="showLoginForm" style="color: #871919 !important;">Sign in</a></p>
                        </div>
                    </form>
                </div>

                <!-- Login Form -->
                <div id="loginFormContainer" class="form-container form-visible">
                    <h2 class="text-xl font-semibold mb-5 text-black">Sign in to your account</h2>

                    <form id="loginForm" action="">
                        <div class="mb-4 relative">
                            <div class="flex items-center border border-gray-300 bg-gray-50 rounded-md">
                                <span class="pl-3 pr-2 text-gray-500">
                                    <i class="material-icons text-sm">email</i>
                                </span>
                                <input type="email" id="loginEmail" placeholder="Email Address"
                                    class="w-full p-2.5 bg-gray-50 focus:outline-none rounded-md">
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden" id="loginEmailError">Please enter a valid email address</p>
                        </div>

                        <div class="mb-4 relative">
                            <div class="flex items-center border border-gray-300 bg-gray-50 rounded-md">
                                <span class="pl-3 pr-2 text-gray-500">
                                    <i class="material-icons text-sm">lock</i>
                                </span>
                                <input type="password" id="loginPassword" placeholder="Password"
                                    class="w-full p-2.5 bg-gray-50 focus:outline-none rounded-md">
                                <button type="button" class="pr-3" id="toggleLoginPassword">
                                    <i class="material-icons text-gray-500">visibility_off</i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-5 flex justify-between items-center">
                            <label class="flex items-center">
                                <input type="hidden" name="remember" value="0">
<input type="checkbox" id="rememberMe" name="remember" value="1" class="mr-2 h-4 w-4 accent-green-500">

                                <span class="text-sm text-gray-600">Remember me</span>
                            </label>
                            <a href="#" class="text-sm text-green-600 hover:underline" id="forgotPassword" style="color: #871919 !important;">Forgot password?</a>
                        </div>

                        <button type="submit" class="w-full gradient-btn text-white p-2.5 flex items-center justify-center rounded-md" style="Background: #871919 !important;">
                            Sign In
                            <i class="material-icons ml-2">arrow_forward</i>
                        </button>

                        <div class="text-center mt-5">
                            <p class="text-sm text-gray-600">Don't have an account? <a href="#" class="text-green-600 hover:underline" id="showSignupForm"style="color: #871919 !important;">Create account</a></p>
                        </div>
                    </form>
                </div>

                <div class="flex space-x-6 w-full justify-center py-8">
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-blue-600 text-white rounded-full hover:bg-blue-700 transform hover:scale-110 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <!-- <a href="#" class="w-10 h-10 flex items-center justify-center bg-sky-400 text-white rounded-full hover:bg-sky-500 transform hover:scale-110 transition-all duration-300 shadow-lg hover:shadow-xl">
                      <i class="fab fa-twitter text-xl"></i>
                    </a> -->
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-gradient-to-r from-purple-500 via-pink-500 to-orange-400 text-white rounded-full hover:from-purple-600 hover:via-pink-600 hover:to-orange-500 transform hover:scale-110 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-blue-700 text-white rounded-full hover:bg-blue-800 transform hover:scale-110 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a>
                    <!-- <a href="#" class="w-10 h-10 flex items-center justify-center bg-red-600 text-white rounded-full hover:bg-red-700 transform hover:scale-110 transition-all duration-300 shadow-lg hover:shadow-xl">
                      <i class="fab fa-youtube text-xl"></i>
                    </a> -->
                </div>
            </div>

            <!-- Info Section with Clip Path -->
            <div class="hidden md:block md:w-6/12 info-section bg-teal-900 text-white">
                <div class="grid-pattern"></div>

                <div class="p-10 h-full flex flex-col">
                    <div class="mb-4 mt-4">
                        <h3 class="text-2xl font-medium mb-2">Financial Freedom Starts Here</h3>
                        <p class="text-gray-300 text-sm">Experience the next generation of financial technology with RedWell's secure and intuitive platform.</p>
                    </div>

                    <div class="flex-grow flex items-center justify-center relative">
                        <!-- Animated elements -->
                        <div class="absolute top-1/4 left-1/4 opacity-20 float-animation">
                            <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="50" cy="50" r="50" fill="#22C55E" fill-opacity="0.2" />
                            </svg>
                        </div>
                        <div class="absolute bottom-1/4 right-1/4 opacity-20 float-animation-delayed">
                            <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="75" cy="75" r="75" fill="#22C55E" fill-opacity="0.2" />
                            </svg>
                        </div>

                        <!-- Modern Financial Chart -->
                        <svg width="340" height="260" viewBox="0 0 340 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Background grid lines -->
                            <path d="M20 40V220" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M80 40V220" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M140 40V220" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M200 40V220" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M260 40V220" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M320 40V220" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />

                            <path d="M20 60H320" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M20 100H320" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M20 140H320" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />
                            <path d="M20 180H320" stroke="#333333" stroke-width="1" stroke-dasharray="4 4" />

                            <!-- Chart Bars with Gradients -->
                            <linearGradient id="barGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#22C55E" />
                                <stop offset="100%" stop-color="#16A34A" />
                            </linearGradient>

                            <!-- Chart Bars -->
                            <rect x="40" y="140" width="30" height="80" fill="url(#barGradient)" rx="2" />
                            <rect x="100" y="120" width="30" height="100" fill="url(#barGradient)" rx="2" />
                            <rect x="160" y="100" width="30" height="120" fill="url(#barGradient)" rx="2" />
                            <rect x="220" y="80" width="30" height="140" fill="url(#barGradient)" rx="2" />
                            <rect x="280" y="60" width="30" height="160" fill="url(#barGradient)" rx="2" />

                            <!-- Horizontal axis -->
                            <path d="M20 220H320" stroke="white" stroke-width="2" />

                            <!-- Data points and line chart -->
                            <linearGradient id="lineGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#22C55E" />
                                <stop offset="100%" stop-color="#16A34A" />
                            </linearGradient>

                            <!-- Area under chart -->
                            <path d="M55 110L115 80L175 60L235 90L295 70L295 220L55 220Z" fill="url(#lineGradient)" fill-opacity="0.1" />

                            <!-- Connecting Line -->
                            <path d="M55 110L115 80L175 60L235 90L295 70" stroke="url(#lineGradient)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

                            <!-- Data points -->
                            <circle cx="55" cy="110" r="6" fill="#22C55E" stroke="black" stroke-width="1" />
                            <circle cx="115" cy="80" r="6" fill="#22C55E" stroke="black" stroke-width="1" />
                            <circle cx="175" cy="60" r="6" fill="#22C55E" stroke="black" stroke-width="1" />
                            <circle cx="235" cy="90" r="6" fill="#22C55E" stroke="black" stroke-width="1" />
                            <circle cx="295" cy="70" r="6" fill="#22C55E" stroke="black" stroke-width="1" />

                            <!-- Growth arrow -->
                            <path d="M275 30L295 30L295 50" stroke="#22C55E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <div class="mb-8">
                        <h4 class="text-lg font-medium mb-3">Why choose RedWell?</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="flex items-center bg-black bg-opacity-50 border border-gray-700 p-3 rounded-md">
                                <i class="material-icons mr-3 text-green-500">security</i>
                                <div>
                                    <h5 class="font-medium">Enterprise Security</h5>
                                    <p class="text-xs text-gray-300">Bank-grade protection for your assets</p>
                                </div>
                            </div>
                            <div class="flex items-center bg-black bg-opacity-50 border border-gray-700 p-3 rounded-md">
                                <i class="fas fa-tachometer-alt mr-3 text-green-500"></i>

                                <div>
                                    <h5 class="font-medium">Lightning Fast</h5>
                                    <p class="text-xs text-gray-300">Real-time transactions & updates</p>
                                </div>
                            </div>

                            <div class="flex items-center bg-black bg-opacity-50 border border-gray-700 p-3 rounded-md">
                                <i class="fas fa-credit-card mr-3 text-green-500"></i>

                                <div>
                                    <h5 class="font-medium">Competitive Fees</h5>
                                    <p class="text-xs text-gray-300">Save more with our transparent pricing</p>
                                </div>
                            </div>
                            <div class="flex items-center bg-black bg-opacity-50 border border-gray-700 p-3 rounded-md">
                                <i class="fas fa-headset mr-3 text-green-500"></i>

                                <div>
                                    <h5 class="font-medium">24/7 Support</h5>
                                    <p class="text-xs text-gray-300">Expert assistance whenever you need</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>

   <script>
    /**
 * Authentication Module
 * Handles login, signup, password management, and UI interactions
 */
(function($) {
    'use strict';
    
    // Main configuration
    const CONFIG = {
        animations: {
            duration: {
                normal: 300,
                fast: 200,
                slow: 400
            },
            passwordVisibilityTimeout: 3000
        },
        selectors: {
            forms: {
                login: '#loginForm',
                signup: '#signupForm',
                resetPassword: '#resetPasswordForm'
            },
            containers: {
                login: '#loginFormContainer',
                signup: '#signupFormContainer'
            },
            buttons: {
                showLogin: '#showLoginForm',
                showSignup: '#showSignupForm',
                forgotPassword: '#forgotPassword'
            },
            inputs: {
                // Login
                loginEmail: '#loginEmail',
                loginPassword: '#loginPassword',
                rememberMe: '#rememberMe',
                // Signup
                fullName: '#fullName',
                signupEmail: '#signupEmail',
                signupPassword: '#signupPassword',
                confirmPassword: '#confirmPassword',
                terms: '#terms',
                rememberSignup: '#rememberSignup',
                // Reset Password
                resetEmail: '#resetEmail'
            },
            feedback: {
                passwordStrength: '#passwordStrength',
                passwordHint: '#passwordHint',
                confirmPasswordFeedback: '#confirmPasswordFeedback',
                // Errors
                fullNameError: '#fullNameError',
                loginEmailError: '#loginEmailError',
                signupEmailError: '#signupEmailError',
                confirmPasswordError: '#confirmPasswordError'
            },
            misc: {
                passwordToggle: '.password-toggle',
                termsLink: '#termsLink',
                loginWelcomeMsg: '#loginWelcomeMsg',
                signupWelcomeMsg: '#signupWelcomeMsg'
            }
        },
        api: {
            login: '/auth_login',
            signup: '/auth_signup',
            resetPassword: '/reset_password'
        },
        validation: {
            email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            minPasswordLength: 6
        }
    };

    // Notification configuration
    function configureNotifications() {
        // Default notification settings
        $.notify.defaults({
            position: "top right",
            className: "info",
            autoHideDelay: 4000,
            showAnimation: 'fadeIn',
            hideAnimation: 'fadeOut',
            showDuration: CONFIG.animations.duration.normal,
            hideDuration: CONFIG.animations.duration.fast,
            elementPosition: 'right',
            globalPosition: 'top right',
            gap: 5
        });

        // Custom notification style
        $.notify.addStyle('notify-custom', {
            html: 
                "<div>" +
                    "<div class='notify-title' data-notify-html='title'/>" +
                    "<div class='notify-message' data-notify-html='message'/>" +
                "</div>",
            classes: {
                base: {
                    "white-space": "nowrap",
                    "background-color": "#ffffff",
                    "padding": "15px",
                    "border-radius": "6px",
                   
                    "color": "#333333",
                    "border-left": "4px solid #ccc",
                    "min-width": "250px",
                    "max-width": "450px"
                },
                success: {
                    "color": "#0f5132",
                    "background-color": "#d1e7dd",
                    "border-color": "#22c55e"
                },
                error: {
                    "color": "#842029",
                    "background-color": "#f8d7da",
                    "border-color": "#dc3545"
                },
                warning: {
                    "color": "#664d03",
                    "background-color": "#fff3cd",
                    "border-color": "#ffca2c"
                }
            }
        });
    }

    // Form utils
    const FormUtils = {
        /**
         * Highlights a field with error styling
         * @param {jQuery} $field - The field to highlight
         */
        highlightField: function($field) {
            $field.addClass("border-red-500")
                  .effect("shake", { times: 2, distance: 5 }, 500);
            
            setTimeout(function() {
                $field.removeClass("border-red-500");
            }, 3000);
        },
        
        /**
         * Sets a button to loading state
         * @param {jQuery} $btn - The button to modify
         * @param {string} loadingText - Text to display while loading
         */
        setButtonLoading: function($btn, loadingText) {
            $btn.prop("disabled", true)
                .html('<svg class="animate-spin h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">' +
                      '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>' +
                      '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">' +
                      '</path></svg> <span class="ml-2">' + loadingText + '</span>');
        },
        
        /**
         * Resets a button from loading state
         * @param {jQuery} $btn - The button to reset
         * @param {string} html - Original HTML content
         */
        resetButton: function($btn, html) {
            $btn.prop("disabled", false).html(html);
        },
        
        /**
         * Shows success animation overlay
         */
        showSuccessAnimation: function() {
            const $overlay = $('<div class="fixed inset-0 bg-green-500 bg-opacity-20 z-50 flex items-center justify-center transition-opacity"></div>')
                .appendTo('body');
            
            const $checkmark = $('<div class="bg-white rounded-full p-4"><i class="material-icons text-5xl text-green-500">check_circle</i></div>')
                .appendTo($overlay);
            
            $checkmark.hide().fadeIn(400).delay(600).fadeOut(400, function() {
                $overlay.fadeOut(200, function() {
                    $(this).remove();
                });
            });
        },
        
        /**
         * Animates a progress bar at the top of the page
         */
        animateProgressBar: function() {
            const $progressBar = $('<div class="fixed top-0 left-0 h-1 bg-green-500 z-50 transition-all duration-2000" style="width: 0%"></div>')
                .appendTo('body');
            
            setTimeout(function() {
                $progressBar.css('width', '100%');
            }, 100);
            
            setTimeout(function() {
                $progressBar.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 2100);
        },
        
        /**
         * Resets form validation state
         * @param {jQuery} $form - The form to reset
         */
        resetValidationState: function($form) {
            $form.find(".error-message").addClass("hidden");
            $form.find("input").removeClass("border-red-500");
        },
        
        /**
         * Validates an email address
         * @param {string} email - Email to validate
         * @returns {boolean} True if valid
         */
        isValidEmail: function(email) {
            return CONFIG.validation.email.test(email);
        }
    };

    // Authentication handlers
    const Auth = {
        /**
         * Handles login form submission
         * @param {Event} e - Form submit event
         */
        handleLogin: function(e) {
            e.preventDefault();

            const $form = $(this);
            let isValid = true;
            
            // Get form values
            const email = $(CONFIG.selectors.inputs.loginEmail).val().trim();
            const password = $(CONFIG.selectors.inputs.loginPassword).val();
            const rememberMe = $(CONFIG.selectors.inputs.rememberMe).is(":checked") ? 1 : 0;
            
            // Reset validation states
            FormUtils.resetValidationState($form);

            // Validate email
            if (!FormUtils.isValidEmail(email)) {
                $(CONFIG.selectors.feedback.loginEmailError).removeClass("hidden");
                FormUtils.highlightField($(CONFIG.selectors.inputs.loginEmail));
                isValid = false;
            }

            // Validate password
            if (password.length === 0) {
                $.notify("Please enter your password", "error");
                FormUtils.highlightField($(CONFIG.selectors.inputs.loginPassword));
                isValid = false;
            }

            // Submit if valid
            if (isValid) {
                const $btn = $form.find("button[type='submit']");
                FormUtils.setButtonLoading($btn, "Signing in...");

                // AJAX Request
                $.ajax({
                    url: CONFIG.api.login,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        email: email,
                        password: password,
                        remember: rememberMe
                    },
                    success: function(response) {
                        FormUtils.resetButton($btn, 'Sign In <i class="material-icons ml-2">arrow_forward</i>');
                        
                        // Show success animation and message
                        FormUtils.showSuccessAnimation();
                        
                        // Show success notification
                        if (response.message) {
                            $.notify({
                                title: "You're back! Redirecting...",
                            }, {
                                style: 'notify-custom',
                                className: 'success',
                                position: "top right",
                                autoHideDelay: 2000,
                                showAnimation: 'fadeIn',
                                hideAnimation: 'fadeOut',
                                showDuration: CONFIG.animations.duration.normal,
                                hideDuration: CONFIG.animations.duration.fast,
                                gap: 5,
                                elementPosition: 'right',
                                globalPosition: 'top right'
                            });
                        }

                        // Redirect after success animation
                        setTimeout(function() {
                            window.location.href = response.redirect || "/dashboard";
                        }, 1500);
                    },
                    error: function(xhr) {
                        FormUtils.resetButton($btn, 'Sign In <i class="material-icons ml-2">arrow_forward</i>');
                        
                        // Handle specific error codes with custom messages
                        if (xhr.status === 401) {
                            // Incorrect password
                            $(CONFIG.selectors.inputs.loginPassword)
                                .addClass("border-red-500")
                                .effect("shake", { times: 2, distance: 5 }, 500);
                            $.notify("Incorrect password. Please try again.", "error");
                        } 
                        else if (xhr.status === 404) {
                            // Email not found
                            $(CONFIG.selectors.inputs.loginEmail)
                                .addClass("border-red-500")
                                .effect("shake", { times: 2, distance: 5 }, 500);
                            $.notify({
                                title: "<strong>Account not found</strong>",
                                message: "Would you like to create an account?",
                                url: "#showSignupForm",
                                target: "_self"
                            }, { 
                                type: 'warning',
                                delay: 5000
                            });
                        }
                        else if (xhr.responseJSON && xhr.responseJSON.message) {
                            $.notify(xhr.responseJSON.message, "error");
                        } else {
                            $.notify("Something went wrong. Please try again.", "error");
                        }
                    }
                });
            }
        },
        
        /**
         * Handles signup form submission
         * @param {Event} e - Form submit event
         */
        handleSignup: function(e) {
            e.preventDefault();

            const $form = $(this);
            let isValid = true;
            
            // Get form values
            const fullName = $(CONFIG.selectors.inputs.fullName).val().trim();
            const email = $(CONFIG.selectors.inputs.signupEmail).val().trim();
            const password = $(CONFIG.selectors.inputs.signupPassword).val();
            const confirmPassword = $(CONFIG.selectors.inputs.confirmPassword).val();
            const termsChecked = $(CONFIG.selectors.inputs.terms).is(":checked");
            const rememberMe = $(CONFIG.selectors.inputs.rememberSignup).is(":checked") ? 1 : 0;

            // Reset validation states
            FormUtils.resetValidationState($form);
            $(CONFIG.selectors.feedback.passwordHint)
                .removeClass("text-red-500")
                .addClass("text-gray-500");

            // Validate full name
            if (fullName === "") {
                $(CONFIG.selectors.feedback.fullNameError).removeClass("hidden");
                FormUtils.highlightField($(CONFIG.selectors.inputs.fullName));
                isValid = false;
            }

            // Validate email
            if (!FormUtils.isValidEmail(email)) {
                $(CONFIG.selectors.feedback.signupEmailError).removeClass("hidden");
                FormUtils.highlightField($(CONFIG.selectors.inputs.signupEmail));
                isValid = false;
            }

            // Validate password
            if (password.length < CONFIG.validation.minPasswordLength) {
                $(CONFIG.selectors.feedback.passwordHint)
                    .text("Password must be at least " + CONFIG.validation.minPasswordLength + " characters")
                    .addClass("text-red-500")
                    .removeClass("text-gray-500");
                FormUtils.highlightField($(CONFIG.selectors.inputs.signupPassword));
                isValid = false;
            }

            // Validate confirm password
            if (password !== confirmPassword) {
                $(CONFIG.selectors.feedback.confirmPasswordError).removeClass("hidden");
                FormUtils.highlightField($(CONFIG.selectors.inputs.confirmPassword));
                isValid = false;
            }

            // Validate terms agreement
            if (!termsChecked) {
                $.notify("Please agree to the Terms of Service", { 
                    className: 'error', 
                    position: 'bottom center' 
                });
                
                $(CONFIG.selectors.inputs.terms).parent().addClass("animate-pulse");
                setTimeout(function() {
                    $(CONFIG.selectors.inputs.terms).parent().removeClass("animate-pulse");
                }, 1000);
                
                isValid = false;
            }

            // Submit if valid
            if (isValid) {
                // Animation for button
                const $btn = $form.find("button[type='submit']");
                FormUtils.setButtonLoading($btn, "Creating account...");

                // AJAX Request
                $.ajax({
                    url: CONFIG.api.signup,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        full_name: fullName,
                        email: email,
                        password: password,
                        remember: rememberMe
                    },
                    success: function(response) {
                        FormUtils.resetButton($btn, 'Create Account <i class="material-icons ml-2">arrow_forward</i>');
                        
                        // Success notification
                        if (response.message) {
                            $.notify({
                                title: "Account ready! Taking you to dashboard..."
                            }, {
                                style: 'notify-custom',
                                className: 'success',
                                position: "top right",
                                autoHideDelay: 2000,
                                showAnimation: 'fadeIn',
                                hideAnimation: 'fadeOut',
                                showDuration: CONFIG.animations.duration.normal,
                                hideDuration: CONFIG.animations.duration.fast,
                                gap: 5,
                                elementPosition: 'right',
                                globalPosition: 'top right'
                            });
                        }
                        
                        // Animate progress to success
                        FormUtils.animateProgressBar();
                        
                        // Redirect after success
                        setTimeout(function() {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else if (response.original && response.original.redirect) {
                                window.location.href = response.original.redirect;
                            } else {
                                window.location.href = '/dashboard';
                            }
                        }, 2000);
                    },
                    error: function(xhr) {
                        FormUtils.resetButton($btn, 'Create Account <i class="material-icons ml-2">arrow_forward</i>');
                        
                        let errorMsg = "Something went wrong. Please try again.";
                        
                        if (xhr.status === 409) {
                            errorMsg = xhr.responseJSON.message || "This email is already registered.";
                            // Show special notification for existing users
                            $.notify({
                                title: "<strong>Account Exists</strong>",
                                message: errorMsg + " Redirecting to login...",
                            }, { 
                                type: 'warning',
                                delay: 3000
                            });
                            
                            // Auto-switch to login form
                            setTimeout(function() {
                                UI.switchToLogin();
                                $(CONFIG.selectors.inputs.loginEmail).val(email).trigger('focus');
                            }, 2000);
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                            $.notify(errorMsg, "error");
                        } else {
                            $.notify(errorMsg, "error");
                        }
                    }
                });
            }
        },
        
        /**
         * Handles password reset request
         * @param {Event} e - Form submit event
         */
        handleResetPassword: function(e) {
            e.preventDefault();
            const email = $(CONFIG.selectors.inputs.resetEmail).val().trim();
            const $form = $(this);
            
            // Validate email
            if (!FormUtils.isValidEmail(email)) {
                $.notify("Please enter a valid email address", "error");
                FormUtils.highlightField($(CONFIG.selectors.inputs.resetEmail));
                return;
            }
            
            // Show loading state
            const $btn = $form.find("button[type='submit']");
            FormUtils.setButtonLoading($btn, "Sending...");
            
            // AJAX Request for password reset
            $.ajax({
                url: CONFIG.api.resetPassword,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    email: email
                },
                success: function(response) {
                    FormUtils.resetButton($btn, 'Send Reset Link');
                    
                    // Close modal and show success notification
                    $(".password-reset-modal").fadeOut(300, function() {
                        $(this).remove();
                        $.notify({
                            title: "<strong>Reset Link Sent</strong>",
                            message: "Password reset instructions have been sent to " + email
                        }, {
                            style: 'notify-custom',
                            className: 'success'
                        });
                    });
                },
                error: function(xhr) {
                    FormUtils.resetButton($btn, 'Send Reset Link');
                    
                    let errorMsg = "Something went wrong. Please try again.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    
                    $.notify({
                        title: "<strong>Error</strong>",
                        message: errorMsg
                    }, {
                        style: 'notify-custom',
                        className: 'error'
                    });
                }
            });
        }
    };

    // UI handlers
    const UI = {
        /**
         * Switch to login form
         */
        switchToLogin: function() {
            $(CONFIG.selectors.containers.signup).removeClass("form-visible").addClass("form-hidden");
            
            setTimeout(function() {
                $(CONFIG.selectors.containers.login).removeClass("form-hidden").addClass("form-visible");
                $(CONFIG.selectors.inputs.loginEmail).focus();
                
                // Animate welcome message if exists
                const $welcomeMsg = $(CONFIG.selectors.misc.loginWelcomeMsg);
                if ($welcomeMsg.length) {
                    $welcomeMsg.addClass("animate-pulse").delay(1000).queue(function() {
                        $(this).removeClass("animate-pulse").dequeue();
                    });
                }
            }, CONFIG.animations.duration.normal);
        },
        
        /**
         * Switch to signup form
         */
        switchToSignup: function() {
            $(CONFIG.selectors.containers.login).removeClass("form-visible").addClass("form-hidden");
            
            setTimeout(function() {
                $(CONFIG.selectors.containers.signup).removeClass("form-hidden").addClass("form-visible");
                $(CONFIG.selectors.inputs.fullName).focus();
                
                // Animate signup message if exists
                const $signupMsg = $(CONFIG.selectors.misc.signupWelcomeMsg);
                if ($signupMsg.length) {
                    $signupMsg.addClass("animate-pulse").delay(1000).queue(function() {
                        $(this).removeClass("animate-pulse").dequeue();
                    });
                }
            }, CONFIG.animations.duration.normal);
        },
        
        /**
         * Toggle password visibility
         */
        togglePasswordVisibility: function() {
            const passwordInput = $($(this).data("target"));
            const icon = $(this).find("i");
            
            if (passwordInput.length === 0) {
                console.error("Password input not found", $(this).data("target"));
                return;
            }
            
            if (passwordInput.attr("type") === "password") {
                passwordInput.attr("type", "text");
                icon.text("visibility").addClass("text-blue-500");
                
                // Auto-hide after timeout for security
                setTimeout(function() {
                    passwordInput.attr("type", "password");
                    icon.text("visibility_off").removeClass("text-blue-500");
                }, CONFIG.animations.passwordVisibilityTimeout);
            } else {
                passwordInput.attr("type", "password");
                icon.text("visibility_off").removeClass("text-blue-500");
            }
        },
        
        /**
         * Update password strength indicator
         */
        updatePasswordStrength: function() {
            const password = $(this).val();
            let strength = 0;
            let width = 0;
            let requirements = [];

            if (password.length > 0) {
                // Check for different password requirements
                const hasLength = password.length >= 8;
                const hasUppercase = /[A-Z]/.test(password);
                const hasLowercase = /[a-z]/.test(password);
                const hasNumbers = /[0-9]/.test(password);
                const hasSpecial = /[^A-Za-z0-9]/.test(password);
                
                // Add strength based on requirements
                if (hasLength) strength += 1;
                if (password.length >= 12) strength += 1;
                if (hasUppercase) strength += 1;
                if (hasNumbers) strength += 1;
                if (hasSpecial) strength += 1;
                
                // Build feedback message
                if (!hasLength) requirements.push("at least 8 characters");
                if (!hasUppercase) requirements.push("an uppercase letter");
                if (!hasLowercase) requirements.push("a lowercase letter");
                if (!hasNumbers) requirements.push("a number");
                if (!hasSpecial) requirements.push("a special character");
                
                // Calculate percentage
                width = (strength / 5) * 100;

                // Update hint text based on strength
                let strengthText = "";
                if (width <= 20) {
                    strengthText = "Password is very weak";
                } else if (width <= 40) {
                    strengthText = "Password is weak";
                } else if (width <= 60) {
                    strengthText = "Password is moderate";
                } else if (width <= 80) {
                    strengthText = "Password is strong";
                } else {
                    strengthText = "Password is very strong";
                }
                
                $(CONFIG.selectors.feedback.passwordHint).html(strengthText);
                
                // Add requirements if there are any
                if (requirements.length > 0) {
                    $(CONFIG.selectors.feedback.passwordHint).append("<br><small class='text-gray-600'>Add " + requirements.join(", ") + "</small>");
                }

                // Update strength meter
                $(CONFIG.selectors.feedback.passwordStrength).css({
                    "width": width + "%",
                    "transition": "width 0.5s ease-in-out"
                });

                // Update color based on strength with smooth transitions
                if (width <= 30) {
                    $(CONFIG.selectors.feedback.passwordStrength)
                        .removeClass("bg-yellow-500 bg-green-500")
                        .addClass("bg-red-500");
                } else if (width <= 60) {
                    $(CONFIG.selectors.feedback.passwordStrength)
                        .removeClass("bg-red-500 bg-green-500")
                        .addClass("bg-yellow-500");
                } else {
                    $(CONFIG.selectors.feedback.passwordStrength)
                        .removeClass("bg-red-500 bg-yellow-500")
                        .addClass("bg-green-500");
                }
            } else {
                $(CONFIG.selectors.feedback.passwordStrength)
                    .css("width", "0%")
                    .removeClass("bg-red-500 bg-yellow-500 bg-green-500");
                $(CONFIG.selectors.feedback.passwordHint)
                    .text("Password must be at least 8 characters");
            }
        },
        
        /**
         * Check if password confirmation matches
         */
        checkPasswordMatch: function() {
            const password = $(CONFIG.selectors.inputs.signupPassword).val();
            const confirm = $(this).val();
            
            if (confirm.length > 0) {
                if (password === confirm) {
                    $(CONFIG.selectors.feedback.confirmPasswordFeedback)
                        .removeClass("text-red-500")
                        .addClass("text-green-500")
                        .html("<i class='material-icons text-sm align-text-bottom'>check_circle</i> Passwords match");
                } else {
                    $(CONFIG.selectors.feedback.confirmPasswordFeedback)
                        .removeClass("text-green-500")
                        .addClass("text-red-500")
                        .html("<i class='material-icons text-sm align-text-bottom'>error</i> Passwords don't match");
                }
            } else {
                $(CONFIG.selectors.feedback.confirmPasswordFeedback).html("");
            }
        },
        
        /**
         * Show password reset modal
         */
        showPasswordResetModal: function(e) {
            e.preventDefault();
            
            // Create a modal for password reset
            const $modal = $(`
                <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 password-reset-modal">
                    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md transform transition-all">
                        <h3 class="text-xl font-bold mb-4">Reset Password</h3>
                        <p class="text-gray-600 mb-4">Enter your email address and we'll send you a link to reset your password.</p>
                        <form id="resetPasswordForm">
                            <div class="mb-4">
                                <input type="email" id="resetEmail" class="w-full px-3 py-2 border rounded-lg" placeholder="Your email address" required>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <button type="button" id="cancelReset" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Cancel</button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Send Reset Link</button>
                            </div>
                        </form>
                    </div>
                </div>
            `).appendTo('body').hide().fadeIn(CONFIG.animations.duration.normal);
            
            // Pre-fill with login email if available
            const loginEmail = $(CONFIG.selectors.inputs.loginEmail).val();
            if (loginEmail) {
                $(CONFIG.selectors.inputs.resetEmail).val(loginEmail);
            }
            
            // Handle cancel
            $("#cancelReset").click(function() {
                $modal.fadeOut(CONFIG.animations.duration.normal, function() {
                    $(this).remove();
                });
            });
            
            // Handle form submission
            $(CONFIG.selectors.forms.resetPassword).submit(Auth.handleResetPassword);
        },
        
        /**
         * Handle terms link click
         */
        handleTermsLink: function(e) {
            e.preventDefault();
            // You would normally open terms in a modal here
            $.notify("Terms of Service document would open here", "info");
        }
    };

    // Initialize everything when document is ready
    $(document).ready(function() {
        // Configure notifications
        configureNotifications();
        
        // Bind form switching events
        $(CONFIG.selectors.buttons.showLogin).click(function(e) {
            e.preventDefault();
            UI.switchToLogin();
        });

        $(CONFIG.selectors.buttons.showSignup).click(function(e) {
            e.preventDefault();
            UI.switchToSignup();
        });
        
        // Bind password visibility toggle
        $(CONFIG.selectors.misc.passwordToggle).click(UI.togglePasswordVisibility);
        
        // Bind password strength meter
        $(CONFIG.selectors.inputs.signupPassword).on("input", UI.updatePasswordStrength);
        
        // Bind password confirmation checker
        $(CONFIG.selectors.inputs.confirmPassword).on("input", UI.checkPasswordMatch);
        
        // Bind form submissions
        $(CONFIG.selectors.forms.login).submit(Auth.handleLogin);
        $(CONFIG.selectors.forms.signup).submit(Auth.handleSignup);
        
        // Bind forgot password link
        $(CONFIG.selectors.buttons.forgotPassword).click(UI.showPasswordResetModal);
        
        // Bind terms link
        $(CONFIG.selectors.misc.termsLink).click(UI.handleTermsLink);
        
        // Initialize UI state - optionally set initial form
        if (window.location.hash === "#signup") {
            UI.switchToSignup();
        } else {
            UI.switchToLogin();
        }
        
        // Set focus on first input field of visible form
        setTimeout(function() {
            if ($(CONFIG.selectors.containers.login).hasClass("form-visible")) {
                $(CONFIG.selectors.inputs.loginEmail).focus();
            } else {
                $(CONFIG.selectors.inputs.fullName).focus();
            }
        }, 500);
    });
    
    /**
     * Error handling for AJAX requests
     */
    $(document).ajaxError(function(event, jqXHR, settings, thrownError) {
        // Log error to console in development environment
        if (window.env === 'development') {
            console.error('AJAX Error:', thrownError, jqXHR);
        }
        
        // Handle global fallback for server errors
        if (jqXHR.status >= 500) {
            $.notify({
                title: '<strong>Server Error</strong>',
                message: 'We\'re experiencing technical difficulties. Please try again later.'
            }, {
                style: 'notify-custom',
                className: 'error'
            });
        }
    });
    
    /**
     * Security enhancements:
     * - Prevent XSS by escaping user content before inserting into DOM
     * - Add CSRF token to all AJAX requests automatically
     */
    const Security = {
        /**
         * Initialize security features
         */
        init: function() {
            // Add CSRF token to all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            // Escape content for protection against XSS
            this.escapeUserContent();
        },
        
        /**
         * Escape HTML in user-generated content
         */
        escapeUserContent: function() {
            $('.user-content').each(function() {
                const originalContent = $(this).html();
                const escapedContent = $('<div>').text(originalContent).html();
                $(this).html(escapedContent);
            });
        },
        
        /**
         * Helper function to safely display user content
         * @param {string} content - The content to escape
         * @returns {string} Escaped HTML
         */
        escapeHTML: function(content) {
            return $('<div>').text(content).html();
        }
    };
    
    /**
     * Analytics tracking for user interactions
     */
    const Analytics = {
        /**
         * Track form submission attempt
         * @param {string} formType - Type of form (login/signup)
         * @param {boolean} isSuccess - Whether submission was successful
         */
        trackFormSubmission: function(formType, isSuccess) {
            if (typeof window.analytics !== 'undefined') {
                window.analytics.track('Form Submission', {
                    form_type: formType,
                    success: isSuccess,
                    timestamp: new Date().toISOString()
                });
            }
        },
        
        /**
         * Track form view
         * @param {string} formType - Type of form (login/signup)
         */
        trackFormView: function(formType) {
            if (typeof window.analytics !== 'undefined') {
                window.analytics.track('Form View', {
                    form_type: formType,
                    timestamp: new Date().toISOString()
                });
            }
        }
    };
    
    /**
     * Accessibility improvements
     */
    const Accessibility = {
        /**
         * Initialize accessibility features
         */
        init: function() {
            this.ensureFormLabels();
            this.setupKeyboardNavigation();
            this.addARIAAttributes();
        },
        
        /**
         * Ensure all form controls have proper labels
         */
        ensureFormLabels: function() {
            $('input, select, textarea').each(function() {
                const id = $(this).attr('id');
                if (id && $('label[for="' + id + '"]').length === 0) {
                    const placeholder = $(this).attr('placeholder') || '';
                    if (placeholder) {
                        $(this).before('<label for="' + id + '" class="sr-only">' + placeholder + '</label>');
                    }
                }
            });
        },
        
        /**
         * Setup keyboard navigation for forms
         */
        setupKeyboardNavigation: function() {
            // Allow users to press Enter to submit forms
            $('.auth-form input').keypress(function(e) {
                if (e.which === 13) { // Enter key
                    $(this).closest('form').submit();
                }
            });
            
            // Add tab index where needed
            $('button, a, input, select, textarea').not('[tabindex]').each(function(index) {
                $(this).attr('tabindex', index + 1);
            });
        },
        
        /**
         * Add proper ARIA attributes for accessibility
         */
        addARIAAttributes: function() {
            // Add aria-required to required fields
            $('input[required], select[required], textarea[required]').attr('aria-required', 'true');
            
            // Add aria-invalid to fields with errors
            $('.error-message').each(function() {
                if (!$(this).hasClass('hidden')) {
                    const inputId = $(this).attr('id').replace('Error', '');
                    $('#' + inputId).attr('aria-invalid', 'true');
                }
            });
            
            // Add role="alert" to notifications
            $.notify.addStyle('accessibility', {
                html: '<div role="alert" aria-live="assertive">' +
                      '<div data-notify-html="title"></div>' +
                      '<div data-notify-html="message"></div>' +
                      '</div>'
            });
        }
    };
    
    // Initialize security features
    Security.init();
    
    // Initialize accessibility improvements
    Accessibility.init();
    
})(jQuery);
   </script>
   
   
   
<script>
document.getElementById('toggleLoginPassword').addEventListener('click', function () {
    const passwordField = document.getElementById('loginPassword');
    const icon = document.getElementById('toggleIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.textContent = 'visibility'; // show icon
    } else {
        passwordField.type = 'password';
        icon.textContent = 'visibility_off'; // hide icon
    }
});
</script>

</body>

</html>










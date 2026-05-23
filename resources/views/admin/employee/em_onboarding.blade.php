@extends('layouts.admin.app')
@section('title',ucfirst($page_title))

@section('style')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /*font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;*/
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            background-image: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
        }

        .text-center {
            text-align: start;
        }

        .heading-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: #1a202c;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
            margin-bottom: 5px;
        }

        .heading-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            /* background: linear-gradient(90deg, #3b82f6, #60a5fa); */
            /* border-radius: 2px; */
        }

        .heading-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            font-weight: 400;
            margin-bottom: 25px;
        }

        .form-gradient-line {
            height: 3px;
            border: none;
            background: linear-gradient(to right, rgba(59, 130, 246, 0.1), rgba(59, 130, 246, 0.8), rgba(59, 130, 246, 0.1));
            margin: 0 auto;
            margin-bottom: 30px;
            width: 80%;
            border-radius: 2px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .error-message {
            display: none;
            color: #F44336;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            transition: all 0.3s ease;
        }

        .error-message.visible {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .input-error {
            border-color: #F44336 !important;
            box-shadow: 0 0 0 1px rgba(244, 67, 54, 0.2) !important;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        .shake {
            animation: shake 0.5s;
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 35px;
            background: #fff;
            border-radius: 12px;
            /* box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); */
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-section h2 {
            margin-bottom: 20px;
            color: #3b82f6;
            font-size: 1.3rem;
            font-weight: 600;
            position: relative;
            padding-left: 15px;
        }

        .form-section h2::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(to bottom, #3b82f6, #60a5fa);
            border-radius: 4px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px 15px;
        }

        .form-group {
            flex: 1 0 300px;
            margin: 0 10px 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4b5563;
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="tel"],
        input[type="url"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
            background-color: #fff;
        }

        input::placeholder {
            color: #94a3b8;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            margin-top: 20px;
            background-color: #f8fafc;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        input[type="checkbox"] {
            margin-right: 10px;
            margin-top: 4px;
            width: 18px;
            height: 18px;
            accent-color: #3b82f6;
        }

        .checkbox-label {
            font-size: 0.95rem;
            color: #4b5563;
            line-height: 1.5;
        }

        .submit-btn {
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.25);
        }

        .submit-btn:hover {
            background: linear-gradient(to right, #2563eb, #3b82f6);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(59, 130, 246, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .required::after {
            content: "*";
            color: #ef4444;
            margin-left: 4px;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 25px 20px;
                margin: 10px;
            }

            .form-group {
                flex: 1 0 100%;
                margin: 0 0 15px;
            }

            .form-row {
                margin: 0 0 10px;
            }

            .heading-title {
                font-size: 1.75rem;
            }

            .heading-subtitle {
                font-size: 1rem;
            }
        }

        /* Form validation styling */
        input:invalid:focus,
        select:invalid:focus,
        textarea:invalid:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.25);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        /* Progress indicator for multi-step form (optional) */
        .progress-container {
            margin-bottom: 30px;
        }

        .progress-bar {
            height: 6px;
            background-color: #e2e8f0;
            border-radius: 3px;
            position: relative;
        }

        .progress-fill {
            position: absolute;
            height: 100%;
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            border-radius: 3px;
            transition: width 0.3s ease;
            width: 20%;
            /* Will be updated via JS */
        }
    </style>
    <link href="{{ url('public/css/jquerysctipttop.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('content')



<div class="content-w" id="employeeOnboardingModel">
        <div class="content-box">
            <div class="element-wrapper">
                <div class="element-box">
                    <div class="min-h-screen flex flex-col items-center py-6 px-4 sm:px-6">
                        <div class="w-full form-container">
                            <div class="text-center">
                                <h1 class="heading-title">Reseller Onboarding</h1>
                                <p class="heading-subtitle">Complete the form below to set up your Reselller account</p>
                            </div>

                            <hr style="border:2px solid rgba(0, 0, 0, 0.137);margin-top:15px;margin-bottom:15px;">

                            <!-- Optional Progress Bar -->
                            <!--{{-- <div class="progress-container">-->
                            <!--    <div class="progress-bar">-->
                            <!--        <div class="progress-fill" id="formProgress"></div>-->
                            <!--    </div>-->
                            <!--</div> --}}-->

                            <form id="onboardingForm" method="POST" action="">
                                @csrf

                                <!-- PERSONAL DETAILS SECTION -->
                                <div class="form-section" id="section1" style="margin-top:15px;">
                                    <h2>Details</h2>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="name" class="required">Full Name</label>
                                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                                required>
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="name-error">Please enter your name</div>

                                        </div>
                                        <div class="form-group">
                                            <label for="mobile" class="required">Mobile Number</label>
                                            <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}"
                                                required>
                                            @error('mobile')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="mobile-error">Please enter a valid mobile number
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="required">Email</label>
                                            <input type="text" id="email" name="email" value="{{ old('email') }}"
                                                required>
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="email-error">Please enter a valid mobile number
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="required">PAN Number</label>
                                            <input type="text" id="pan" name="pan" value="{{ old('pan') }}"
                                                required>
                                            @error('pan')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="pan-error">Please enter a valid PAN NUMBER
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="required">Aadhaar Name</label>
                                            <input type="text" id="aadhar_name" name="aadhar_name"
                                                value="{{ old('aadhar_name') }}" required>
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="aadhar_name-error">Please enter a valid PAN
                                                NUMBER
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="required">Aadhar Number</label>
                                            <input type="text" id="aadhar_number" name="aadhar_number"
                                                value="{{ old('aadhar_number') }}" required>
                                            @error('aadhar_number')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="aadhar_number-error">Please enter a valid PAN
                                                NUMBER
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="required">Beneficiary Name</label>
                                            <input type="text" id="beneficiary_name" name="beneficiary_name"
                                                value="{{ old('beneficiary_name') }}" required>
                                            @error('beneficiary_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="beneficiary_name-error">Please enter a valid Beneficiary Name
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="number" class="required">Account Number</label>
                                            <input type="text" id="bank_account_number" name="bank_account_number"
                                                value="{{ old('bank_account_number') }}" required>
                                            @error('bank_account_number')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="bank_account_number-error">Please enter a valid Account Number
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="number" class="required">IFSC</label>
                                            <input type="text" id="ifsc" name="ifsc"
                                                value="{{ old('ifsc') }}" required>
                                            @error('ifsc')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="error-message" id="ifsc-error">Please enter a valid IFSC Code
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="contact_name">Password</label>
                                            <input type="password" id="password" name="password"
                                                value="">
                                            <div class="error-message" id="contact_name-error">Please enter password</div>
                                            @error('password')
                                                <span class="text-danger">{{ $message }}</span>
                                            
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="contact_number">Confirm Password</label>
                                            <input type="password" id="c_password" name="c_password"
                                                value="{{ old('c_password') }}">
                                            <div class="error-message" id="contact_number-error">Please enter your confirm password field</div>
                                        </div>
                                    </div>
                                </div>

                          
                                    <button type="submit" id="submit" class="submit-btn">Submit Application</button>
                               
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    
@endsection


@section('scripts')

    <script src="{{ asset('js/handlebars.js') }}"></script>
    <script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('js/jszip.min.js') }}"></script>
    <script src="{{ asset('js/vfs_fonts.js') }}"></script>
    <script src="{{ asset('js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin-js/user-list.js') }}"></script>
    <script src="{{ asset('admin-js/notify.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('onboardingForm');
            const inputs = form.querySelectorAll('input, select, textarea');

            // Enter key → go to next field
            inputs.forEach(function(input, index) {
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const next = inputs[index + 1];
                        if (next) {
                            next.focus();
                        } else {
                            document.getElementById('submit').click();
                        }
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Validation regex
            const validationPatterns = {
                name: /^[a-zA-Z\s]{2,50}$/,
                mobile: /^[6-9]\d{9}$/,
                pan: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/,
                email: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
                aadhar_number: /^\d{12}$/,
                aadhar_name: /^[a-zA-Z\s]{2,50}$/,
                ifsc: /^[A-Z]{4}0[A-Z0-9]{6}$/,
                bank_account_number: /^\d{9,18}$/,
                beneficiary_name: /^[a-zA-Z\s]{2,50}$/
            };

            // Required fields
            const requiredFields = [
                'name', 'email', 'mobile', 'pan', 'aadhar_number', 'aadhar_name', 'password', 'c_password','ifsc','bank_account_number','beneficiary_name'
            ];

            // Show error
            function showError(fieldId, message) {
                const errorElement = $(`#${fieldId}-error`);
                errorElement.text(message).css('display', 'block');
                $(`#${fieldId}`).addClass('input-error shake');
                setTimeout(() => {
                    $(`#${fieldId}`).removeClass('shake');
                }, 500);
            }

            // Hide error
            function hideError(fieldId) {
                $(`#${fieldId}-error`).css('display', 'none');
                $(`#${fieldId}`).removeClass('input-error');
            }

            // Validate single field
            function validateField(fieldId, value) {
                if (requiredFields.includes(fieldId) && !value.trim()) {
                    showError(fieldId, `This field is required`);
                    return false;
                }

                if (!value.trim()) {
                    hideError(fieldId);
                    return true;
                }

                switch (fieldId) {
                    case 'name':
                    case 'aadhar_name':
                        if (!validationPatterns.name.test(value)) {
                            showError(fieldId, 'Please enter a valid name (letters only)');
                            return false;
                        }
                        break;

                    case 'aadhar_number':
                        if (!validationPatterns.aadhar_number.test(value)) {
                            showError(fieldId, 'Please enter a valid Aadhar number');
                            return false;
                        }
                        break;

                    case 'mobile':
                        if (!validationPatterns.mobile.test(value)) {
                            showError(fieldId, 'Please enter a valid 10-digit mobile number');
                            return false;
                        }
                        break;

                    case 'pan':
                        if (!validationPatterns.pan.test(value)) {
                            showError(fieldId, 'Please enter a valid PAN (e.g., ABCDE1234F)');
                            return false;
                        }
                        break;

                    case 'email':
                        if (!validationPatterns.email.test(value)) {
                            showError(fieldId, 'Please enter a valid email');
                            return false;
                        }
                        break;
                    case 'ifsc':
                        if (!validationPatterns.ifsc.test(value)) {
                            showError(fieldId, 'Please enter a valid ifsc code');
                            return false;
                        }
                        break;
                    case 'bank_account_number':
                        if (!validationPatterns.bank_account_number.test(value)) {
                            showError(fieldId, 'Please enter a valid Account number');
                            return false;
                        }
                        break;
                    case 'beneficiary_name':
                        if (!validationPatterns.beneficiary_name.test(value)) {
                            showError(fieldId, 'Please enter a valid beneficiary name');
                            return false;
                        }
                        break;

                    case 'c_password':
                        const pass = $('#password').val();
                        if (value !== pass) {
                            showError(fieldId, 'Passwords do not match');
                            return false;
                        }
                        break;
                }

                hideError(fieldId);
                return true;
            }

            // Real-time validation
            $('input, select, textarea').on('input change', function() {
                validateField(this.id, $(this).val());
            });

            // Submit form
            $('#onboardingForm').on('submit', function(e) {
                e.preventDefault();

                let isValid = true;

                // Validate required
                requiredFields.forEach(field => {
                    const value = $(`#${field}`).val();
                    if (!validateField(field, value)) {
                        isValid = false;
                    }
                });

                if (isValid) {
                    const submitBtn = $(this).find('button[type="submit"]');
                    const originalBtnText = submitBtn.html();
                    submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...');
                    submitBtn.prop('disabled', true);

                    $.ajax({
                        url: "{{ route('add.employee.onboarding') }}",
                        type: 'POST',
                        data: $(this).serialize(),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            submitBtn.html(originalBtnText);
                            submitBtn.prop('disabled', false);

                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Reselller has been onboarded successfully',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });

                            document.getElementById('onboardingForm').reset();
                        },
                        error: function(xhr) {
                            submitBtn.html(originalBtnText);
                            submitBtn.prop('disabled', false);

                            let errorMessage = 'Something went wrong. Please try again.';
                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.message) errorMessage = response.message;
                                if (response.errors) {
                                    for (const field in response.errors) {
                                        showError(field, response.errors[field][0]);
                                    }
                                }
                            } catch (e) {}

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    });
                } else {
                    const firstError = $('.error-message:visible').first();
                    if (firstError.length) {
                        $('html, body').animate({
                            scrollTop: firstError.offset().top - 100
                        }, 500);
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        text: 'Please correct the errors before submitting.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        });
    </script>

@endsection

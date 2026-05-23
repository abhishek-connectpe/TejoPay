<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" type="text/css" href="{{asset('auth/style.css')}}" />
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
    .input-field
    {
        margin-bottom: 25px;
    }
    .help-block {
        color: red;
        min-width: 360px;
    }
</style>
</head>
<body>
    <div class="container">

        <div class="panels-container">

            <div class="panel left-panel">
                <div class="content">
                    <h1>Welcome To Rafintech</h1>
                    <br>
                    <br>
                    <br>
                    <br>

                    <h3>Oh no!! 😥</h3>
                    
                    <br>
                    <p>Enter your email, and we'll send you instructions on how to reset your password.</p>
                    
                </div>
                <img src="{{asset('auth/img/forgot.svg')}}" class="image" alt="">
            </div>
        </div>
        <div class="forms-container">
            <div class="signin-signup">
                <!--<form action="#" class="forgot-password-form">-->
                <!--    <h2 class="title">Forgot Password</h2>-->
                <!--    <div class="input-field">-->
                <!--        <i class="fas fa-envelope"></i>-->
                <!--        <input type="email" placeholder="Email" />-->
                <!--    </div>-->
                <!--    <input type="submit" value="Reset Password" class="btn solid" />-->

                <!--    <a href="index.html" class="forgot-password-link">Back To Sign In Page</a>-->
                <!--</form>-->
                <form id="kt_sign_in_forms" class="forgot-password-form"
        action="{{ route('password.email') }}" method="post">
		@csrf
        @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <h2 class="title">Forgot Password</h2>
                    <div class="input-field">
                        <i class="fas fa-envelope"></i>
                        <input class="form-control" placeholder="Enter your E-Mail Address" name="email" type="email">
                        @if($errors->has('email'))
        				<div class="help-block form-text with-errors form-control-feedback" role="alert">{{ $errors->first('email') }}</div>
            			@endif
                        <div class="pre-icon os-icon os-icon-email-2-at2"></div>
                    </div>
                    <button class="mr-2 mb-2 btn btn-primary" type="submit">     {{ __('Send  Link') }}</button>
                    <a href="{{url('login')}}" class="forgot-password-link" >Back to Sign In</a>
        
          
        
        </form>
            </div>
        </div>
    </div>

    <script src="{{asset('auth/app.js')}}"></script>
</body>
</html>

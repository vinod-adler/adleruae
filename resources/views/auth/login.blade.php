<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"> -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" >
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}" >
    <link rel="icon" type="image/png" href="{{ asset('images/png_logo.png') }}">

    <title>Adler Admin</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="{{route('register')}}" method="post">
                {!! csrf_field() !!}
                <a href="{{ url('/') }}" rel="noopener noreferrer" >
                    <img src="{{ asset('images/logo123.png') }}" class="logo" alt="Adler Talent" width="80" height="88">
                </a>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif
                <input type="text" name="name" class="form-control" id="name" placeholder="Name" required>
                <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password" required>
                <button type="submit">Sign Up</button>
            </form>
        </div>
        <div class="form-container sign-in">
            <form action="{{ route('login.post') }}" method="post">
                {!! csrf_field() !!}
                <img src="images/logo123.png" class="logo-icon-1" alt="logo"><br><br>
                <!-- <h1>Sign In</h1> -->
               
                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif
                <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" >
                <input type="password" name="password" class="form-control" id="password" >
                <!-- <a href="#">Forget Your Password?</a> -->
                <button type="submit">Log In</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Stay Updated on your Daily Progress.</p>
                    <button class="hidden" id="login">Log In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Welcome !</h1>
                    <p>Stay Updated on your Daily Progress.</p>
                    <button class="hidden" id="register">Continue</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
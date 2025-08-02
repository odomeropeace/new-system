<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{setting_by_key('title')}} | Login</title>

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/font-awesome/css/font-awesome.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

</head>

<body class="login-bg">

    <div class="middle-box text-center loginscreen animated fadeInDown">
        <div>
            <p></p>
            <form class="m-t" role="form" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                     <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autofocus>
					  @error('email'))
                            <span class="invalid-feedback">
                                <strong>{{ $message('email') }}</strong>
                            </span>
                        @enderror
                </div>
                <div class="form-group">
                    <input id="password" type="password" class="form-control @error('email') is-invalid @enderror" value="12345678" name="password">
					@error('password'))
                            <span class="invalid-feedback">
                                <strong>{{ $message('password') }}</strong>
                            </span>
                        @enderror
                </div>
                <button type="submit" class="btn btn-primary block full-width m-b">Login</button>

              
              
               
            </form>
            <p class="m-t"> <small>{{setting_by_key('title')}}  &copy; {{date("Y")}}</small> </p>
        </div>
    </div>

    <!-- Mainly scripts -->
    <script src="{{ asset('js/jquery-2.1.1.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>

</body>

</html>

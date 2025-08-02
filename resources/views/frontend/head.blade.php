<head>
    <meta charset="utf-8">
    <title> {!! setting_by_key('title') !!} </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    
    <link rel="icon" href="{{ asset('assets/frontend/img/favicon.png') }}" type="image/png" sizes="16x16"> 
    
    <!-- Core CSS -->
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.css') }}"><!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/frontend/css/font-awesome-animation.css') }}"><!-- Awesome-animation -->
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/frontend/font-awesome/css/font-awesome.min.css') }}"><!-- font-awesome -->
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/frontend/css/magnific-popup.css') }}"><!-- POP up CSS -->
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/frontend/css/blog-style.css') }}"><!-- Light Theme Core CSS -->
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}"><!-- Light Theme Core CSS -->
    
    <!-- Google Fonts here -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Cookie" rel="stylesheet">
	
	<script type="text/javascript" src="{{ asset('assets/frontend/js/jquery-1.11.1.min.js') }}"></script><!-- jquery -->
	
	<link href="{{ asset('assets/css/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/plugins/sweetalert/sweetalert.min.js') }}"></script>
	
    
</head>
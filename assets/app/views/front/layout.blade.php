<!doctype html>
<!-- (c)Microsoft dr.watson generator -->
<html>
<head>
	<meta charset="UTF-8">
	<title>@yield('title', Config::get('app.title'))</title>
	@section('meta')
		<meta name="description" content="{{Config::get('app.description')}}"/>
		<meta name="title" content="@yield('title', Config::get('app.title'))" />
		<meta name="keywords" content="mucha, blog">
		<meta name="author" content="Misha Vyrtsev">
		<link rel="image_src" href="@yield('meta_image', url('/app/assets/img/meta-image.png'))" />
		<link rel="shortcut icon" href="{{url('/app/assets/img/favicon.png')}}">
		<link rel="apple-touch-icon-precomposed" href="{{url("/app/assets/img/iphone.png")}}" />
		<meta property="og:title" content="@yield('title', Config::get('app.title'))"/>
		<meta property="og:image" content="@yield('meta_image', url('/app/assets/img/gmeta-image.png'))"/>
		<meta name="viewport" content="width=1000">
		<link rel="alternate" type="application/rss+xml" title="Mucha feed" href="/rss" />
	@show
	@section('scripts')
		<script src="/app/assets/js/main.js" defer></script>
	@show
	@section('styles')
		<link rel="stylesheet" href="/app/assets/css/style.css" media="none" onload="if(media!='all')media='all'">
		<noscript><link rel="stylesheet" href="/app/assets/css/style.css"></noscript>
	@show
</head>
<body class='body'>
	@include('front/parts/main-header', ['classes' => ["body__header"]])
	<main class="content body__content">
		@section('content')
		@show
	</main>
	@include('front/parts/main-footer', ['classes' => ["body__footer"]])
</body>
</html>

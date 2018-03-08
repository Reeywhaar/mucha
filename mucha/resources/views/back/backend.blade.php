<html>
<head>
	<meta charset="UTF-8">
	<title>Dashboard</title>
	<base href="/">
	<link href="/mucha/dashboard/fav.png" rel="shortcut icon" type="image/png"/>
	<meta name="dashboard_base" content="{{url('/dashboard')}}">
	<meta name="dashboard_static_base" content="{{url('/mucha/dashboard')}}">
	<meta name="upload_path" content="{{Config::get('app.image_path')}}">
	<meta name="csrf_token" content="{{csrf_token()}}">
	<meta name="api_key" content="{{$api_key}}">
	<style>
		html, body{
			margin:0;
			padding:0;
			min-width: 900px;
		}
		body{
			font-family: "Helvetica", "Arial", sans-serif;
			color: #444;
		}
	</style>
</head>
<body>
	<div class="app">
		<h1 style="margin-top:40vh;text-align:center">Loading...</h1>
	</app>
	<?php if(Config::get("app.env") === "local"):?>
		<script src="/mucha/dashboard/dist/vendor.js"></script>
		<script src="/mucha/dashboard/dist/app.js"></script>
	<?php else:?>
		<script src="/mucha/dashboard/dist/vendor.min.js"></script>
		<script src="/mucha/dashboard/dist/app.min.js"></script>
	<?php endif;?>
</body>
</html>

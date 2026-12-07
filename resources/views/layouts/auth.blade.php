<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title', 'Legna da Ardere Trasaghis')</title>
	<link rel="stylesheet" href="{{ asset('css/pages.css') }}?ver=8">
</head>
<body class="auth-layout">
	<div class="auth-page">
		<a href="{{ route('home') }}" class="auth-logo" aria-label="Legna da Ardere Trasaghis">
			<img src="{{ asset('images/logo-trasaghis.png') }}" alt="Legna da Ardere Trasaghis">
		</a>
		@yield('content')
	</div>
</body>
</html>

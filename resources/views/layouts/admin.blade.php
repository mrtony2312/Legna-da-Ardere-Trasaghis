<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title>@yield('title', 'Administration') — Legna da Ardere Trasaghis</title>
	<link rel="stylesheet" href="{{ asset('css/admin.css') }}?ver=5">
</head>
<body>
	<div class="admin-shell">
		<a href="{{ route('home') }}" class="admin-logo">
			<img src="{{ asset('images/logo-trasaghis.png') }}" alt="Legna da Ardere Trasaghis">
		</a>
		@yield('content')
	</div>
</body>
</html>

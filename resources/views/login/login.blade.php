<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login</title>
	<link rel="stylesheet" href="login/css/style.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
	<link rel="shortcut icon" href="{{ asset('images/logo_rasi-removebg.png') }}" />
</head>
<body>
    @include('sweetalert::alert')
	<nav>
		<div class="nav-left">
			<img src="{{ asset('images/logo_rasi-removebg.png') }}" alt="logo" class="logo">
			<label class="nama-logo">Rapor Siswa</label>
		</div>
	</nav>
	<section>
		<div class="form">
			<div class="head-login">
				<img src="{{ asset('images/logo_rasi-removebg.png') }}" alt="logo" class="logo-form">
				<label class="text-login">LOGIN</label>
			</div>
			<form action="/logins" method="POST">
				@csrf
				<div class="username">
					<input type="text" placeholder="Username" name="email">
				</div>
				<div class="password">
					<input type="password" placeholder="Password" name="password">
				</div>
				<div class="button">
					<button type="submit">Login</button>	
				</div>
			</form>
		</div>
	</section>
	<footer>
		<div class="list">
			<ul>
				<li><i class="fa-brands fa-facebook"></i> Facebook</li>
				<li><i class="fa-brands fa-instagram"></i> Instagram</li>
				<li><i class="fa-solid fa-envelope"></i> Email</li>
			</ul>
			<ul>
				<li><i class="fa-solid fa-phone"></i> No</li>
				<li><i class="fa-regular fa-map"></i> Alamat</li>
				<li><i class="fa-brands fa-chrome"></i> Website</li>
			</ul>
		</div>
		<div class="copyright">
			<img src="login/img/logo-remove.png" alt="logo">
			<label>COPYRIGHT 2022</label>
		</div>
	</footer>
</body>
</html>

<script src="https://kit.fontawesome.com/8a23fffdf2.js" crossorigin="anonymous"></script>
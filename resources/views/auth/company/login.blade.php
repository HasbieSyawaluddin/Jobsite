<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Jobsite | Login</title>
	<link rel="stylesheet" href="{{ asset('assets/form.css') }}">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>
	<form action="{{route('logincompany')}}" method="post">
		@csrf
		<div class="wrapper">
			@if($errors->any())
			<div class="alert alert-danger">
				@foreach($errors->all() as $item)
				{{ $item }}
				@endforeach
			</div>
			@endif
			@if(Session::get('success'))
			<div class="alert alert-success alert-dismissible fade show">
				{{ session::get('success')}}
			</div>
			@endif

			<div class="heading">
				<h2>Haloo Jobsiter!</h2>
				<p>Silahkan Log in</p>
			</div>

			<div class="input-group">
				<input type="text" id="username" class="input-field" placeholder="Email" name="email">
			</div>

			<div class="input-group">
				<input type="password" id="password" class="input-field" placeholder="Password" name="password">
			</div>


			<div class="input-group">
				<button type="submit">Login <i class="fa-solid fa-arrow-right"></i></button>
			</div>

			<a href="{{ route ('registercompany')}}">Belum Punya Akun? Klik disini!</a>
		</div>

		<!-- <div class="form-floating mb-3">
			<input type="email" class="form-control" id="floatingInput" placeholder="" name="email" value="{{ old ('email')}}">
			<label for="floatingInput">Alamat Email Perusahaan</label>
		</div>
		<div class="form-floating mb-3">
			<input type="password" class="form-control" id="floatingInput" placeholder="" name="password">
			<label for="password">Password</label>
		</div> -->

	</form>
</body>

</html>
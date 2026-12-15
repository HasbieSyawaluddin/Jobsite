<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Jobsite | Register</title>
	<link rel="stylesheet" href="{{ asset('assets/form.css') }}">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>
	<form action="{{route('register')}}" method="post" enctype="multipart/form-data">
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
				<h2>Haloo!</h2>
				<p>Ingin Bergabung Menjadi Jobsiter?</p>
			</div>

			<div class="input-group">
				<input type="email" id="username" class="input-field" placeholder="Alamat Email" name="email">
			</div>

			<div class="input-group">
				<input type="text" id="password" class="input-field" placeholder="Nama Lengkap" name="name">
			</div>

			<div class="input-group">
				<input type="tel" id="username" class="input-field" placeholder="Nomor Telepon" name="telp">
			</div>

			<div class="input-group">
				<input type="password" id="password" class="input-field" placeholder="Password" name="password">
			</div>


			<div class="input-group">
				<button type="submit">Register <i class="fa-solid fa-arrow-right"></i></button>
			</div>

			<a href="{{ route ('login')}}">Sudah Punya Akun? Login disini!</a>

		</div>
		<!-- <div class="form-floating mb-3">
			<input type="email" class="form-control" id="floatingInput" placeholder="" name="email">
			<label for="floatingInput">Alamat Email</label>
		</div>
		<div class="form-floating mb-3">
			<input type="text" class="form-control" id="floatingInput" placeholder="" name="name">
			<label for="floatingInput">Nama Lengkap</label>
		</div>
		<div class="form-floating mb-3">
			<input type="tel" class="form-control" id="floatingInput" placeholder="" name="telp" pattern="[0]{1}[0-9]{10,12}">
			<label for="floatingInput">Telepon</label>
		</div>
		<div class="form-floating mb-3">
			<input type="password" class="form-control" id="floatingInput" placeholder="" name="password">
			<label for="password">Password</label>
		</div>
		<button type="submit" class="btn btn-primary">Submit</button> -->
	</form>
</body>

</html>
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

<body style="background-color: #F3F3F3">
	<form action="{{route('registercompany')}}" method="post" enctype="multipart/form-data">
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
				<input type="email" id="username" class="input-field" placeholder="Email Perusahaan" name="email">
			</div>

			<div class="input-group">
				<input type="text" id="password" class="input-field" placeholder="Nama Perusahaan" name="name">
			</div>

			<div class="input-group">
				<input type="tel" id="username" class="input-field" placeholder="Telepon Perusahaan" name="telp">
			</div>

			<div class="input-group">
				<input type="password" id="password" class="input-field" placeholder="Password" name="password">
			</div>


			<div class="input-group">
				<button type="submit">Register <i class="fa-solid fa-arrow-right"></i></button>
			</div>

			<a href="{{ route ('logincompany')}}" style="text-decoration: none;">Sudah Punya Akun? Login disini!</a>

		</div>
	</form>
</body>

</html>
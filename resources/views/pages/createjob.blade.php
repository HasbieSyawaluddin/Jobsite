@include('layout.app')
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Jobsite | Posting</title>
	<link rel="stylesheet" href="{{ asset('assets/post.css') }}">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>
	<div class="container">
		<div class="form">
			<h2>Posting Pekerjaan</h2>
			<form action="{{route ('posting')}}" method="post" enctype="multipart/form-data">
				@csrf
				@if($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach($errors->all() as $item)
						<li>{{ $item }}</li>
						@endforeach
					</ul>
				</div>
				@endif
				@if(Session::get('success'))
				<div class="alert alert-success alert-dismissible fade show">
					<ul>
						<li>{{ session::get('success')}}</li>
					</ul>
				</div>
				@endif
				<select name="type">
					<option selected="true" disabled="disabled">Pilih Tipe Waktu Pekerjaan</option>
					<option value="Full Time">Full Time</option>
					<option value="Part Time">Part Time</option>
				</select>
				<select name="job">
					<option selected="true" disabled="disabled">Pilih Pekerjaan</option>
					<option value="Back-End Developer">Back-End Developer</option>
					<option value="Front-End Developer">Front-End Developer</option>
					<option value="Full Stack Developer">Full Stack Developer</option>
					<option value="Web Desainer">Web Designer</option>
					<option value="Android Developer">Android Developer</option>
					<option value="IOS Developer">IOS Developer</option>
					<option value="Mobile Desainer">Mobile Designer</option>
				</select>
				<input type="text" name="place" placeholder="Tempat Bekerja"/>
				<textarea name="desk" placeholder="Deskripsi Pekerjaan"></textarea>
				<textarea name="req" placeholder="Kebutuhan Pekerjaan"></textarea>
				<button>Posting</button>
			</form>
		</div>
	</div>
	<!-- <form action="{{route ('posting')}}" method="post" enctype="multipart/form-data">
		@csrf
		@if($errors->any())
		<div class="alert alert-danger">
			<ul>
				@foreach($errors->all() as $item)
				<li>{{ $item }}</li>
				@endforeach
			</ul>
		</div>
		@endif
		@if(Session::get('success'))
		<div class="alert alert-success alert-dismissible fade show">
			<ul>
				<li>{{ session::get('success')}}</li>
			</ul>
		</div>
		@endif
		<div class="container py-5 w">
			<h1>Posting Pekerjaan</h1>
			<form class="p-md-5 border rounded-3 bg-body-tertiary">
				<div class="form-floating mb-3">
					<input type="text" id="form4Example1" class="form-control" name="type"/>
					<label class="form-label" for="form4Example1" >Tipe Waktu Pekerjaan</label>
				</div>
				<div class="form-floating mb-3">
					<input type="text" id="form4Example2" class="form-control" name="job"/>
					<label class="form-label" for="form4Example2" >Nama Pekerjaan</label>
				</div>
				<div class="form-floating mb-3">
					<input type="text" id="form4Example2" class="form-control" name="place" />
					<label class="form-label" for="form4Example2" >Tempat Bekerja</label>
				</div>
				<div class="form-floating mb-3">
					<textarea class="form-control" id="form4Example3" rows="4" name="desk"></textarea>
					<label class="form-label" for="form4Example3" >Deskripsi Pekerjaan</label>
				</div>
				<div class="form-floating mb-3">
					<textarea class="form-control" id="form4Example3" rows="4" name="req" ></textarea>
					<label class="form-label" for="form4Example3" >Kebutuhan Pekerjaan</label>
				</div>
				<button type="submit" class="w-100 btn btn-lg btn-primary">Send</button>
			</form>
		</div>
	</form> -->
</body>

</html>


<!-- <div class="form-floating mb-3">
	<input type="text" class="form-control" id="floatingInput" placeholder="" name="type">
	<label for="floatingInput">Type Waktu Pekerjaan</label>
</div>
<div class="form-floating mb-3">
	<input type="text" class="form-control" id="floatingInput" placeholder="" name="job">
	<label for="floatingInput">Nama Pekerjaan</label>
</div>
<div class="form-floating mb-3">
	<input type="text" class="form-control" id="floatingInput" placeholder="" name="place">
	<label for="floatingInput">Tempat Bekerja</label>
</div>
<div class="form-floating mb-3">
	<input type="text" class="form-control" id="floatingInput" placeholder="" name="desk">
	<label for="floatingInput">Deskripsi Pekerjaan</label>
</div>
<div class="form-floating mb-3">
	<input type="text" class="form-control" id="floatingInput" placeholder="" name="req">
	<label for="floatingInput">Kebutuhan Pekerjaan</label>
</div> -->
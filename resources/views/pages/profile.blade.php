@include('layout.app')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    <title>Profile</title>
</head>
<body>
<div class="container">
    <h1 class="text-center pt-4">Pelamar Pekerjaan</h1>

<div class="container table-responsive py-5"> 
<table class="table table-bordered table-hover">
  <thead class="thead-dark">
    <tr>
      <th scope="col">Nama Pelamar</th>
      <th scope="col">CV</th>
      <th scope="col">Posisi</th>
      <th scope="col">Tanggal Melamar</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>
    @if($getuser != null)
    @foreach($getuser as $index  => $item)
    <tr>
      <th scope="row">{{$item->name}}</th>
      <td><a href="storage/cv/{{$item->cv}}">{{$item->cv}}</a></td>
      <th scope="row">{{$getjob[$index]->job}}</th>
      <th scope="row">{{$dataapply[$index]->created_at}}</th>
      <th>
        <form action="{{route('acc', $dataapply[$index]->id)}}" method="POST">
          @method("GET")
          <a href="{{route('acc', $dataapply[$index]->id)}}" style="text-decoration: none;">Terima</a>
          <!-- <button type="submit" >Acc</button> -->
        </form>
      </th>
    </tr>
    @endforeach
    @else
    <tr>
      <th scope="row">Kosong</th>
      <td>Kosong</td>
      <td>Kosong</td>
      <td>Kosong</td>
    </tr>
    @endif
  </tbody>
</table>
</div>

</div>
</body>
<!-- <script type="text/javascript">
    
  $(function () {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('profile') }}",
        columns: [
            {data: 'id', name: 'id'},
            {data: 'cv', name: 'cv'},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
      
  });
</script> -->
</html>
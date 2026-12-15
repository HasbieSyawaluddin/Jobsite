@include('layout.app')

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobsite</title>
</head>

<body style="background-color: #F3F3F3;">
    <div class="container-fluid">
        <div class="w-50 mx-auto" style="padding: 30px 10px 10px 10px;">
            <form class="d-flex" role="search" action="{{route ('search')}}" method="get">
                <input class="form-control me-2" type="search" placeholder="Cari Pekerjaan" aria-label="Search" name="search">
                @if(Auth::guard('companies')->check())
                <div class="btn-group">
                    <a href="" class="btn btn-primary">Search</a>
                    <a href="{{route ('posting')}}" class="btn btn-primary">Posting</a>
                </div>
                @else
                <button class="btn btn-outline-success" type="submit">Search</button>
                @endif
            </form>
        </div>
    </div>
    <div style="padding: 0 30px 30px 30px; height: auto;">
        <div class="row mt-5">
            @foreach ($search as $item)
            <div class="col-md-3">
                <a href="{{route('detail', ['id' => $item->id])}}" style="text-decoration: none;">
                    <div class="card border-dark mb-3" style="max-width: 25rem; ">
                        <div class="card-header text-center" style="font-size: larger; font-weight: bold; background-color: #265073; color: white;">{{$item->job}}</div>
                        <div class="card-body" >
                            <h5 class="card-title">{{$item->type}}</h5>
                            <br>
                            <p class="card-text" style="font-size: large; font-weight: bold; color: #528cfd;">{{$item->place}}</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</body>
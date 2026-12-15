@include('layout.app')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body style="background-color: #efefef;">
    <div class="d-flex justify-content-center" style="margin-top: 50px; ">
        <div class="bg-white" style="width: 70%; height: auto; padding: 30px; border-radius: 30px;">
            <div>
                <h1 style="font-weight: bold;">{{$detailcompany->name}}</h1>
            </div>
            <br><br><br>
            <h3 style="font-weight: bold; color:#7F7F7F;">{{$detail->type}}</h3>
            <h1 style="font-weight: bold;">{{$detail->job}}</h1>
            <h2 style="font-weight: bold; color: #528cfd;">{{$detail->place}}</h2>
            <br><br><br>
            <h2>Deskripsi Pekerjaan</h2>
            <p style="font-weight: bold; color: #7F7F7F; font-size: larger; word-break: break-all;">{{$detail->desk}}</p>
            <br><br>
            <h2>Persyaratan Bekerja</h2>
            <p style="font-weight: bold; color: #7F7F7F; font-size: larger; word-break: break-all;">{{$detail->req}}</p>
            <br><br><br>

            @if(Auth::guard('web')->check())
            <h2 style="font-weight: bold; text-align: center;">Melamar Pekerjaan</h2>
            <form action="{{route('apply')}}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="text" name="getidjob" id="" value="{{$detail->id}}" hidden>
                <input type="text" name="getidcompany" id="" value="{{$detailcompany->id}}" hidden>
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3 row g-3">
                            <label for="formFile" class="card-title">Silahkan Upload CV anda</label>
                            <input class="form-control" type="file" id="formFile" name="cv">
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </div>
                </div>
            </form>
            @elseif(Auth::guard('companies')->check())
            @else
            <h2 style="font-weight: bold; text-align: center;">Melamar Pekerjaan</h2>
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 row g-3">
                        <label for="formFile" class="card-title">Silahkan Login Terlebih Dahulu</label>
                        <input class="form-control" type="file" id="formFile" disabled>
                        <button type="button" class="btn btn-primary" disabled>Upload</button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</body>

</html>
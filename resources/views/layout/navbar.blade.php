<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    @if(Auth::guard('companies')->check())
    <div style="background-color: #265073; width: 100wh; height: 120px; border-radius: 0px 0px 0 300px; padding: 30px; display: flex;" class="justify-content-around align-items-center">
        <a style="text-decoration: none;" href="/">
            <h1 style="color: white;">Jobsite</h1>
        </a>
        <div style="display: flex;" class="align-items-center gap-3">
            <a href="{{route ('profile')}}" style="text-decoration: none; color: white; margin-top: 10px;">
                <h5>Profile</h5>
            </a>
            <form action="{{ route ('logoutcompany')}}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-info btn-lg text-light" style="--bs-btn-padding-x: 30px;">Logout</button>
            </form>
        </div>
    </div>
    @elseif(Auth::guard('web')->check())
    <div style="background-color: #265073; width: 100wh; height: 120px; border-radius: 0px 0px 0px 100px; padding: 30px; display: flex;" class="justify-content-around align-items-center">
        <h1 style="color: white;">Jobsite</h1>
        <div style="display: flex;" class="align-items-center gap-3">
            <a href="{{route ('up')}}" style="text-decoration: none; color: white; margin-top: 10px;">
                <h5>Profile</h5>
            </a>
            <form action="{{ route ('logout')}}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-info btn-lg text-light" style="--bs-btn-padding-x: 30px;">Logout</button>
            </form>
        </div>
    </div>
    @else
    <!-- <header>
        <div class="navbar1">
            <div class="logo">
                <h1 style="color: white;">Jobsite</h1>
            </div>
            <ul class="links">
                <li>
                    <a href="">Login</a>
                </li>
                <li>
                    <a href="">Register</a>
                </li>
            </ul>
            <div class="icons">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </header> -->
    <div style="background-color: #265073; width: 100wh; height: 120px; border-radius: 0px 0px 0px 100px; padding: 30px; display: flex;" class="justify-content-around align-items-center">
        <h1 style="color: white;">Jobsite</h1>
        <div style="display: flex;" class="align-items-center gap-3">
            <a href="{{ route ('login')}}">
                <button type="button" class="btn btn-outline-info btn-lg text-light" style="--bs-btn-padding-x: 30px;" href>Login</button>
            </a>
            <a href="{{ route ('logincompany')}}" style="text-decoration: none; color: white;">
                <h5 style="color: white; margin-top: 10px;">Untuk Perusahaan</h5>
            </a>
        </div>
    </div>
    @endif
<!-- 
    <style>
        li{
            list-style: none;
        }
        a{
            text-decoration: none;
            color: white;
            font-size: 1rem;
        }
        a:hover{
            color: orange;
        }
        header{
            position: relative;
            padding: 0 2rem;
        }
        .navbar1{
            background-color: black;
            width: 100%;
            height: 60px;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar1 .logo a{
            font-size: 1.5rem;
            font-weight: bold
        }
        .navbar1 .links{
            display: flex;
            gap: 2rem;
        }
        .navbar1 .icons{
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }
        @media (max-width: 992px){
            .navbar1 .links{
                display: none;
            }
        }
    </style> -->
</body>

</html>
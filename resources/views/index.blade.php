<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pendalungan Express</title>
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <style>
        body{
            background-color: #F4F7FE !important;
        }
        .bgatas{
            height: 300px;
            background: url("{{asset('bg.jpg')}}") no-repeat center center;
            background-size: cover;
            border-radius: 20px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-body shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">Pendalungan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link" aria-current="page" href=".">Beranda</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="{{url('/cektiket')}}">Cetak Bukti</a>
                </li>
            </ul>
            </div>
        </div>
    </nav> 
    <main class="flex-grow-1">
        <div class="container py-4 min-vh-75"> 
            {{-- min-vh-75 = tinggi minimal 75% viewport height --}}
            @yield('konten')
        </div>
    </main>
    <footer class="bg-white border-top mt-3">
        <div class="container">
            <div class="row">
                <div class="col-md-12 p-3">
                    <p class="text-muted text-center">Copyright &copy; 2022 Pendalungan Express</p>
                </div>
            </div>
        </div>
    </footer>
</body>
<script src="{{asset('js/bootstrap.min.js')}}"></script>
</html>
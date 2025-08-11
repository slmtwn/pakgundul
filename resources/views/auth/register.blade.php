
<!--
=========================================================
* Argon Dashboard 3 - v2.1.0
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard
* Copyright 2024 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title>
        Form Pendaftaran
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />
</head>

<body class="">
<main class="main-content  mt-0">
    <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg" style="background-image: url('../assets/img/bg-smart-home-1.jpg'); background-position: top;">
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 text-center mx-auto">
                    <h1 class="text-white mb-2 mt-5">Selamat Datang</h1>
                    <p class="text-lead text-white">Badan Keuangan dan Aset Daerah Kab. Gunungkidul</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row mt-lg-30 mt-md-n50 mt-n12 justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
                <div class="card z-index-0">
                    <div class="card-header text-center pt-4">
                        <h5>Form Pendaftaran</h5>
                    </div>
                    <div class="card-body m-2">
                        <form action="{{route('account.processRegister')}}" method="post">
                            @csrf
                            <div class="input-group input-group-outline my-3">
                                <input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Nama" aria-label="Name">
                            </div>
                            @error('name')
                            <div class="alert alert-primary text-white" role="alert">
                                 {{ $message }}
                            </div>
                            @enderror
                            <div class="input-group input-group-outline my-3">
                                <input type="email" name="email" value="{{old('email')}}" class="form-control" placeholder="Email" aria-label="Email">
                            </div>
                            @error('email')
                            <div class="alert alert-primary text-white" role="alert">
                                {{ $message }}
                            </div>
                            @enderror
                            <div class="input-group input-group-outline my-3">
                                <input type="password" name="password" class="form-control" placeholder="Password" aria-label="Password">
                            </div>
                            @error('password')
                            <div class="alert alert-primary text-white" role="alert">
                                {{ $message }}
                            </div>
                            @enderror
                            <div class="input-group input-group-outline my-3">
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" aria-label="Password">
                            </div>
                            @error('password_confirmation')
                            <div class="alert alert-primary text-white" role="alert">
                                {{ $message }}
                            </div>
                            @enderror
                            <div class="text-center">
                                <button type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2">Daftar</button>
                            </div>
                            <p class="text-sm mt-3 mb-0">Sudah memiliki akun? <a href="{{route('account.login')}}" class="text-dark font-weight-bolder">Masuk</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- -------- START FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
<footer class="footer py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-2 mx-auto text-center small">Copyright © 2024 - {{date('Y')}}.
                <a href="https://bkad.gunungkidulkab.go.id" target="_blank" class="text-secondary  mb-sm-0 mb-0">
                    Badan Keuangan dan Aset Daerah Kabupaten Gunungkidul
                </a>
            </div>
            <div class="col-lg-8 mx-auto text-center mb-4 mt-0">
                <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
                    <span class="text-lg fab fa-dribbble"></span>
                </a>
                <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
                    <span class="text-lg fab fa-instagram"></span>
                </a>
                <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
                    <span class="text-lg fab fa-youtube"></span>
                </a>
            </div>
        </div>
    </div>
</footer>
<!-- -------- END FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
<!--   Core JS Files   -->
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
<script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
            damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
</script>
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="../assets/js/material-dashboard.min.js?v=3.2.0"></script>
</body>

</html>


    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white my-2"
           id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
               aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand px-4 py-3 m-0" href=" {{route('account.dashboard')}}"
               target="_blank">
                <img src="../assets/img/logo-ct-dark.png" class="navbar-brand-img" width="26" height="26" alt="main_logo">
                <span class="ms-1 text-sm text-dark">B K A D</span>
            </a> 
        </div>
        <hr class="horizontal dark mt-0 mb-2">
        <div class="collapse navbar-collapse  w-auto" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item mt-3">
                    <h6 class="ps-4 text-uppercase text-xs text-dark font-weight-bolder opacity-8">MENU UTAMA</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{('dashboard')}}">
                        <i class="material-symbols-rounded opacity-5">dashboard</i>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{'sppt'}}">
                        <i class="material-symbols-rounded opacity-5">receipt_long</i>
                        <span class="nav-link-text ms-1">SPPT</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{'pembayaran'}}">
                        <i class="material-symbols-rounded opacity-5">payments</i>
                        <span class="nav-link-text ms-1">Pembayaran</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{'lebihbayar'}}">
                        <i class="material-symbols-rounded opacity-5">post_add</i>
                        <span class="nav-link-text ms-1">Lebih Bayar</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{'kurangbayar'}}">
                        <i class="material-symbols-rounded opacity-5">shadow_minus</i>
                        <span class="nav-link-text ms-1">Kurang Bayar</span>
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 text-uppercase text-xs text-dark font-weight-bolder opacity-8">Account pages</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{route('account.profile')}}">
                        <i class="material-symbols-rounded opacity-5">person</i>
                        <span class="nav-link-text ms-1">Profile</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('account.logout') }}">
                        <i class="material-symbols-rounded opacity-5">logout</i>
                        <span class="nav-link-text ms-1">Sign Out</span>
                    </a>
                </li>
            </ul>
        </div>

    </aside>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur"
             data-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Halaman</a></li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ $title }}</li>
                    </ol>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                        {{-- jam --}}
                        <script type="text/javascript">
                            function date_time(id)
                            {
                                date = new Date;
                                year = date.getFullYear();
                                month = date.getMonth();
                                months = new Array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Augustus', 'September', 'Oktober', 'November', 'Desember');
                                d = date.getDate();
                                day = date.getDay();
                                days = new Array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
                                h = date.getHours();
                                if(h<10)
                                {
                                    h = "0"+h;
                                }
                                m = date.getMinutes();
                                if(m<10)
                                {
                                    m = "0"+m;
                                }
                                s = date.getSeconds();
                                if(s<10)
                                {
                                    s = "0"+s;
                                }
                                result = ''+days[day]+','+' '+d+' '+months[month]+' '+year+' - '+' '+h+':'+m+':'+s;
                                document.getElementById(id).innerHTML = result;
                                setTimeout('date_time("'+id+'");','1000');
                                return true;
                            }
                        </script>
                        <span class="text-sm leading-normal" id="date_time"></span>
                        <script type="text/javascript">
                            window.onload = date_time('date_time');
                        </script>
                    </div>
                    <ul class="navbar-nav d-flex align-items-center  justify-content-end">
                        <li class="nav-item d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body font-weight-bold px-0">
                                <i class="fa fa-user me-sm-1"></i>
                                <span class="d-sm-inline d-none">Halo, <b> {{ Auth::user()->name }}</b></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

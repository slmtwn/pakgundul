@extends('layout.main')
@section('content')

<main class="main-content position-relative border-radius-lg ">
        <div class="container-fluid py-1">
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">REALISASI SEBELUMNYA</p>
                                        <h5 class="font-weight-bolder">
                                            Rp{{number_format($sebelum[0]->realisasi,0,',','.')}}
                                        </h5>
                                        <hr class="dark horizontal my-0">
                                        <p class="mb-0">
                                            <span class="text-primary text-sm font-weight-bolder">Realisasi s/d H-1</span>
                                        </p>
                                    </div>

                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                                        <i class="material-symbols-rounded opacity-10">undo</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Realisasi Hari Ini</p>

                                        <h5 class="font-weight-bolder">
                                            Rp{{number_format($sekarang[0]->realisasi,0,',','.')}}
                                        </h5>
                                        <hr class="dark horizontal my-0">
                                        <p class="mb-0">
                                            <span class="text-warning text-sm font-weight-bolder">Realisasi hari ini</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-md icon-shape bg-gradient-warning shadow-warning shadow text-center border-radius-lg">
                                        <i class="material-symbols-rounded opacity-10">check</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Realisasi</p>
                                        <h5 class="font-weight-bolder">
                                            Rp{{number_format($totalrealisasi[0]->realisasi,0,',','.')}}
                                        </h5>
                                        <hr class="dark horizontal my-0">
                                        <p class="mb-0">
                                            <span class="text-success text-sm font-weight-bolder">Realisasi s/d hari ini</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-md icon-shape bg-gradient-success shadow-success shadow text-center border-radius-xl">
                                        <i class="material-symbols-rounded opacity-10">menu</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-8">
                                    <div class="numbers">
                                        <p class="text-sm mb-0 text-uppercase font-weight-bold">Piutang</p>
                                        <h5 class="font-weight-bolder">
                                            Rp{{number_format($piutang[0]->piutang,0,',','.')}}
                                        </h5>
                                        <hr class="dark horizontal my-0">
                                        <p class="mb-0">
                                            <span class="text-danger text-sm font-weight-bolder">Tagihan belum terbayar</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4 text-end">
                                    <div class="icon icon-md icon-shape bg-gradient-danger shadow-danger shadow text-center border-radius-xl">
                                        <i class="material-symbols-rounded opacity-10">do_not_disturb_on</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-6 mb-lg-0 mb-4">
                    <div class="card z-index-2 h-100">
                        <div class="card-header pb-0 pt-3 bg-transparent">
                            <h6 class="text-uppercase">Perkembangan Realisasi tahun {{date('Y')}}</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="chart">
                                <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
                            </div>
                            <script src="../../assets/js/plugins/chartjs.min.js"></script>
                            <script class="card-body p-3">
                                var ctx2 = document.getElementById("chart-line").getContext("2d");
                                var label={!! json_encode($label) !!};
                                var pokok={!! json_encode($pokok) !!};
                                var denda={!! json_encode($denda) !!};
                                new Chart(ctx2, {
                                    type: "line",
                                    data: {
                                        labels: label,
                                        datasets: [{
                                            label: "POKOK",
                                            tension: 0,
                                            borderWidth: 2,
                                            pointRadius: 3,
                                            pointBackgroundColor: "#43A047",
                                            pointBorderColor: "transparent",
                                            borderColor: "#43A047",
                                            backgroundColor: "transparent",
                                            fill: true,
                                            data: pokok,
                                            maxBarThickness: 6

                                        }, {
                                            label: "DENDA",
                                            tension: 0,
                                            borderWidth: 2,
                                            pointRadius: 3,
                                            pointBackgroundColor: "#cc3300",
                                            pointBorderColor: "#cc3300",
                                            borderColor: "#cc3300",
                                            backgroundColor: "transparent",
                                            fill: true,
                                            data: denda,
                                            maxBarThickness: 6

                                        }],
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                display: true,
                                            },
                                            tooltip: {
                                                callbacks: {
                                                    title: function(context) {
                                                        const fullMonths = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                                                        return fullMonths[context[0].dataIndex];
                                                    }
                                                }
                                            }
                                        },
                                        interaction: {
                                            intersect: false,
                                            mode: 'index',
                                        },
                                        scales: {
                                            y: {
                                                grid: {
                                                    drawBorder: false,
                                                    display: true,
                                                    drawOnChartArea: true,
                                                    drawTicks: false,
                                                    borderDash: [4, 4],
                                                    color: '#e5e5e5'
                                                },
                                                ticks: {
                                                    display: true,
                                                    color: '#737373',
                                                    padding: 10,
                                                    font: {
                                                        size: 12,
                                                        lineHeight: 2
                                                    },
                                                }
                                            },
                                            x: {
                                                grid: {
                                                    drawBorder: false,
                                                    display: false,
                                                    drawOnChartArea: false,
                                                    drawTicks: false,
                                                    borderDash: [5, 5]
                                                },
                                                ticks: {
                                                    display: true,
                                                    color: '#737373',
                                                    padding: 10,
                                                    font: {
                                                        size: 12,
                                                        lineHeight: 2
                                                    },
                                                }
                                            },
                                        },
                                    },
                                });
                            </script>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-lg-0 mb-4">
                        <div class="card z-index-2 h-100">
                            <div class="card-header pb-0 pt-3 bg-transparent"><h6 class="text-uppercase">Kalurahan Lunas Tahun <?=date('Y');?></h6></div>
{{--                            <script src="../../assets/js/plugins/chartjs.min.js"></script>--}}
                                <div class="chart">
                                        <canvas id="chart-bars" class="chart-canvas" height="300"></canvas>
                                </div>
                            <script>
                                var ctx = document.getElementById("chart-bars").getContext("2d");
                                var labelkal={!! json_encode($labelkal) !!};
                                var ketetapan={!! json_encode($ketetapan) !!};
                                var real={!! json_encode($real) !!};
                                new Chart(ctx, {
                                    type: "bar",
                                    data: {
                                        labels: labelkal,
                                        datasets: [{
                                            label: "Realisasi",
                                            tension: 0.4,
                                            borderWidth: 0,
                                            borderRadius: 4,
                                            borderSkipped: true,
                                            backgroundColor: "#009900",
                                            data: real,
                                            barThickness: 'flex'
                                        },
                                        ],
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                display: true,
                                            }
                                        },
                                        interaction: {
                                            intersect: false,
                                            mode: 'index',
                                        },
                                        scales: {
                                            y: {
                                                grid: {
                                                    drawBorder: false,
                                                    display: true,
                                                    drawOnChartArea: true,
                                                    drawTicks: false,
                                                    borderDash: [5, 5],
                                                    color: '#e5e5e5'
                                                },
                                                ticks: {
                                                    suggestedMin: 0,
                                                    suggestedMax: 500,
                                                    beginAtZero: true,
                                                    padding: 10,
                                                    font: {
                                                        size: 10,
                                                        lineHeight: 2
                                                    },
                                                    color: "#737373"
                                                },
                                            },
                                            x: {
                                                grid: {
                                                    drawBorder: false,
                                                    display: false,
                                                    drawOnChartArea: false,
                                                    drawTicks: false,
                                                    borderDash: [5, 5]
                                                },
                                                ticks: {
                                                    display: true,
                                                    color: '#737373',
                                                    padding: 10,
                                                    font: {
                                                        size: 10,
                                                        lineHeight: 2
                                                    },
                                                }
                                            },
                                        },
                                    },
                                });
                            </script>
                            </div>
                        </div>
                </div>
            </div>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-5">
                <div class="card my-2">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                            <h6 class="text-white text-capitalize ps-3">Pembayaran pada tempat pembayaran tahun {{date('Y')}}</h6>
                        </div>
                    </div>
                    <div class="card ">
                            <div class="card-body px-0 pb-2">
                                <div class="table-responsive p-0">
                                    <table class="table align-items-center justify-content-center mb-0">
                                        <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder">TP</th>
                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder ps-2">STTS</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Pokok</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Denda</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Total</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($tempatbayar as $tb)
                                            <tr class="text-sm-end">
                                                <td>
                                                    <div class="d-flex px-2 py-1">
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="text-xs mb-0 opacity-7">{{$tb->tp}}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="text-xs text-secondary mb-0">{{number_format($tb->stts,0,',','.')}}</p>
                                                </td>
                                                <td>
                                                    <p class="text-xs text-secondary mb-0">Rp{{number_format($tb->pokok,0,',','.')}}</p>

                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="text-secondary text-xs font-weight-normal">Rp{{number_format($tb->denda,0,',','.')}}</span>
                                                </td>
                                                <td class="align-middle">
                                                    <p class="text-xs text-secondary mb-0">Rp{{number_format($tb->total,0,',','.')}}</p>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
            </div>
                <div class="col-7">
                    <div class="card my-2">
                        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                                <h6 class="text-white text-capitalize ps-3">Real Time Pembayaran {{date('d M Y')}}</h6>
                            </div>
                        </div>
                        <div class="card-body p-3">
                                        <div class="d-flex align-items-center">
                                            <div class="d-flex flex-column">
                                                @php
                                                date_default_timezone_set('Asia/Jakarta');
                                                // start function tanggal indonesia
                                                function tgl_indo($tanggal){
                                                $bulan = array (
                                                1 => 'Januari',
                                                'Februari',
                                                'Maret',
                                                'April',
                                                'Mei',
                                                'Juni',
                                                'Juli',
                                                'Agustus',
                                                'September',
                                                'Oktober',
                                                'November',
                                                'Desember'
                                                );
                                                $pecahkan = explode('-', $tanggal);
                                                
                                                // variabel pecahkan 0 = tanggal
                                                // variabel pecahkan 1 = bulan
                                                // variabel pecahkan 2 = tahun
                                                
                                                return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
                                                }
                                                //end tanggal indonesia
                                                // start Hari Indonesia
                                                $daftar_hari = array(
                                                'Sunday' => 'Minggu',
                                                'Monday' => 'Senin',
                                                'Tuesday' => 'Selasa',
                                                'Wednesday' => 'Rabu',
                                                'Thursday' => 'Kamis',
                                                'Friday' => 'Jumat',
                                                'Saturday' => 'Sabtu'
                                                );
                                                $date=date('d/m/Y');
                                                $namahari = date('l', strtotime($date));
                                                //end hari indonesia
                                                @endphp
                                                <div class="table-responsive p-0">
                                                    <table class="table align-items-center justify-content-center mb-0">
                                                        <thead class="text-center">
                                                            <tr class="text-center">
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">NOP</th>
                                                                {{-- <th class="text-uppercase text-secondary text-xs font-weight-bolder">Tahun</th> --}}
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">Pokok</th>
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">Denda</th>
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">Total</th>
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">TP</th>
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">Noresi</th>
                                                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">Tgl Bayar</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="product-table-body">
                                                            <!-- Data akan dimuat di sini -->
                                                        </tbody> 
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <script>
                                            // format rupiah
                                                    function formatRupiah(angka) {
                                                        return new Intl.NumberFormat('id-ID', {
                                                            style: 'currency',
                                                            currency: 'IDR',
                                                            minimumFractionDigits: 0
                                                        }).format(angka);
                                                    }
                                                
                                                //ambil data dari table melalui api pembayaran
                                                async function fetchPembayaran() {
                                                    try {
                                                        const response = await fetch('/account/api/pembayaran');
                                                        const pembayaran = await response.json();
                                                        const tbody = document.getElementById('product-table-body');
                                                        tbody.innerHTML = ''; // Kosongkan isi sebelumnya
                                                        pembayaran.forEach(bayar => {
                                                            const row = document.createElement('tr');
                                                            row.innerHTML = `
                                                                <td class="text-uppercase text-secondary text-xs">${bayar.nop+'-'+bayar.tahunpajak}</td>
                                                                <td class="text-uppercase text-secondary text-xs">${formatRupiah(bayar.pokok)}</td>
                                                                <td class="text-uppercase text-secondary text-xs">${formatRupiah(bayar.denda)}</td>
                                                                <td class="text-uppercase text-secondary text-xs">${formatRupiah(bayar.total)}</td>
                                                                <td class="text-uppercase text-secondary text-xs">${bayar.tp}</td>
                                                                <td class="text-uppercase text-secondary text-xs">${bayar.noresi.substring(0,8)+'xxx'}</td>
                                                                <td class="text-uppercase text-secondary text-xs">${bayar.tglbayar}</td>
                                                            `;
                                                            tbody.appendChild(row);
                                                        });
                                                    } catch (error) {
                                                        console.error('Belum ada pembayaran:', error);
                                                    }
                                                }
                                        
                                                // Ambil data pertama kali
                                                fetchPembayaran();
                                        
                                                // Ambil data setiap 5 detik
                                                setInterval(fetchPembayaran, 5000);
                                        </script>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    </div></main>

{{-- <script type="text/javascript">
    window.setTimeout( function() {
        window.location.reload();
    }, 60000);
</script> --}}

@endsection

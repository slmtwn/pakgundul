{{--@dd($lebihbayar)--}}
@extends('layout.main')
@section('content')
    <div class="container-fluid py-0">
        <div class="row my-4">
            <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
                <div class="card">
                    <div class="card-header px-4 pb-2">
                        <div class="row">
                            <div class="col-lg-6 text-lg-start px-5 py-1 text-bold">
                                <i class="far fa-address-card"></i> {{$title}}
                            </div>
                            <hr>
                            <div class="col-lg-6 text-lg-end px-5 py-0">

                            </div>
                        </div>
                        <div class="row m-4 mt-2">
                            <div class="col-lg-12 mb-2">
                                @if(session()->has('message'))
                                    <div class="text-bold text-danger mb-2">{{session('message')}}</div>
                                @endif
                                @if(session()->has('success'))
                                    <div class="text-bold text-success mb-2">{{session('success')}}</div>
                                @endif
                                <div class="form-group">
                                    <div class="card">
                                        <div class="table-responsive">
                                            <table class="table align-items-center mb-0">
                                                <thead>
                                                <tr class="p-2">
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">No</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">NOP</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tahun</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Alamat</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kalurahan WP</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ketetapan</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Dibayar</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lebih</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Bayar</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if(count($lebihbayar))
                                                    @php
                                                        $i=1;
                                                    @endphp
                                                    @foreach($lebihbayar as $lbhbayar)
                                                        <tr>
                                                            <td class="align-middle text-center text-sm">
                                                                <div class="d-flex px-2 py-1">
                                                                    <div class="d-flex flex-column text-center">
                                                                        <h6 class="mb-0 text-xs">{{$i++}}</h6>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="text-xs font-weight-bold mb-0">{{$lbhbayar->nop}}</p>
                                                            </td>
                                                            <td class="align-middle text-center text-sm">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$lbhbayar->thnpajak}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$lbhbayar->nama}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$lbhbayar->alamat}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$lbhbayar->kalurahanwp}}</span>
                                                            </td>

                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{number_format(($lbhbayar->ketetapan),0,',','.')}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{number_format(($lbhbayar->dibayar),0,',','.')}}</span>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{number_format(($lbhbayar->dibayar) - ($lbhbayar->ketetapan),0,',','.')}}</span>
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$lbhbayar->tglbayar}}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9" class="align-middle text-center">
                                                        <span class="text-secondary text-xs font-weight-bold">
                                                             -- Tidak ada data pembayaran --
                                                        </span>
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td colspan="9">

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="10" class="align-middle text-center">
                                                        <span class="text-secondary text-xs font-weight-bold">
                                                            {{$lebihbayar->onEachSide(5)->links()}}
                                                        </span>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

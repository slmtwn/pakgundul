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
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ketetapan</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Dibayar</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kurang</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Bayar</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if(count($kurangbayar))
                                                    @php
                                                        $i=1;
                                                    @endphp
                                                    @foreach($kurangbayar as $krgbayar)
                                                        <tr>
                                                            <td class="align-middle text-center text-sm">
                                                                <div class="d-flex px-2 py-1">
                                                                    <div class="d-flex flex-column text-center">
                                                                        <h6 class="mb-0 text-xs">{{$i++}}</h6>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="text-xs font-weight-bold mb-0">{{$krgbayar->nop}}</p>
                                                            </td>
                                                            <td class="align-middle text-center text-sm">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$krgbayar->thnpajak}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$krgbayar->nama}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$krgbayar->alamat}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{number_format(($krgbayar->ketetapan),0,',','.')}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{number_format(($krgbayar->dibayar),0,',','.')}}</span>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">{{number_format(($krgbayar->kurang),0,',','.')}}</span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <span class="text-secondary text-xs font-weight-bold">
                                                                    [<b>{{$krgbayar->status}}</b>]
                                                                    @switch($krgbayar->status)
                                                                        @case('4')
                                                                            {{'Kurang Bayar'}}
                                                                            @break
                                                                        @case('1')
                                                                            {{'lunas Kurang Bayar'}}
                                                                            @break
                                                                        @default
                                                                            {{'error'}}
                                                                    @endswitch

                                                                </span>
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                <span class="text-secondary text-xs font-weight-bold">{{$krgbayar->tglbayar}}</span>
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
                                                    <td colspan="11" class="align-middle text-center">
                                                        <span class="text-secondary text-xs font-weight-bold">
                                                            {{$kurangbayar->onEachSide(5)->links()}}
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

{{--@dd($pembayaran)--}}
@extends('layout.main')
@section('content')
<div class="container-fluid py-4">
        <div class="row">
            <div class="col-5">
                <div class="card my-2">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                            <h6 class="text-white text-capitalize ps-3">{{$title}}</h6>
                        </div>
                    </div>
                    <div class="card ">
                        <div class="card-body px-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center justify-content-center mb-0">
                                    <thead>
                                    <tr class="text-sm text-lg-center">
                                        <td>Tempat Pembayaran</td>
                                        <td>STTS</td>
                                        <td>Pokok</td>
                                        <td>Denda</td>
                                        <td>Total</td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($pembayaran as $tb)
                                        <tr class="text-sm-end">
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column text-lg-end">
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
                                            <td class="align-middle">
                                                <span class="text-secondary text-xs font-weight-normal">Rp{{number_format($tb->denda,0,',','.')}}</span>
                                            </td>
                                            <td class="align-middle">
                                                <p class="text-xs text-secondary mb-0">Rp{{number_format($tb->total,0,',','.')}}</p>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr class="text-sm-end text-bolder">
                                        <td class="text-sm">Total Penerimaan</td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{number_format($total[0]->tsts,0,',','.')}}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">Rp{{number_format($total[0]->tpokok,0,',','.')}}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">Rp{{number_format($total[0]->tdenda,0,',','.')}}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">Rp{{number_format($total[0]->ttotal,0,',','.')}}</p>
                                        </td>
                                    </tr>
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
                            <h6 class="text-white text-capitalize ps-3">{{$title2}}</h6>
                        </div>
                    </div>
                    <div class="card ">
                        <div class="card-body px-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center justify-content-center mb-0">
                                    <thead>
                                    <tr class="text-sm text-lg-center">
                                        <td>NOP</td>
                                        <td>Tahun Pajak</td>
                                        <td>TP</td>
                                        <td>Pokok</td>
                                        <td>Denda</td>
                                        <td>Total</td>
                                        <td>Tgl Bayar</td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($akhir as $a)
                                        <tr class="text-sm-end">
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column text-lg-end">
                                                        <h6 class="text-xs mb-0 opacity-7">{{$a->nop}}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs text-secondary mb-0">{{$a->thn_pajak_sppt}}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs text-secondary mb-0">{{$a->tp}}</p>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-secondary text-xs font-weight-normal">Rp{{number_format($a->pokok,0,',','.')}}</span>
                                            </td>
                                            <td class="align-middle">
                                                <p class="text-xs text-secondary mb-0">Rp{{number_format($a->denda,0,',','.')}}</p>
                                            </td>
                                            <td class="align-middle">
                                                <p class="text-xs text-secondary mb-0">Rp{{number_format($a->total,0,',','.')}}</p>
                                            </td>
                                            <td class="align-middle">
                                                <p class="text-xs text-secondary mb-0">{{$a->tglbayar}}</p>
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
        </div>
    </div>
@endsection

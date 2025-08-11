@extends('layout.main')
@section('content')
{{--    @dd($tagihan[0]['NOP'])--}}
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="card my-4">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                            <h6 class="text-white text-capitalize ps-3">Tagihan SPPT NOP. {{$tagihan[0]['NOP']}} Tahun {{$tagihan[0]['THNPAJAK']}}</h6>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">NOP</h6>
                                                <p class="text-xs text-secondary mb-0">{{$tagihan[0]['NOP']}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Tahun Pajak</h6>
                                                <p class="text-xs text-secondary mb-0">{{$tagihan[0]['THNPAJAK']}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Nama WP</h6>
                                                <p class="text-xs text-secondary mb-0">{{$tagihan[0]['NAMAWP']}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Alamat WP</h6>
                                                <p class="text-xs text-secondary mb-0">{{$tagihan[0]['ALAMATWP']}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Pokok</h6>
                                                <p class="text-xs text-secondary mb-0">Rp{{number_format($tagihan[0]['POKOK'],0,',','.')}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Denda</h6>
                                                <p class="text-xs text-secondary mb-0">Rp{{number_format($tagihan[0]['DENDA'],0,',','.')}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Tagihan</h6>
                                                <p class="text-xs text-secondary mb-0">Rp{{number_format($tagihan[0]['PBBAMOUNT'],0,',','.')}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card my-4">
                    <div class="card-body px-4 pb-2">
                        @if(session()->has('message'))
                            <div class="alert alert-danger">{{session('message')}}</div>
                        @endif
                        <form method="post" action="{{route('account.payment')}}">
                            @csrf
                            <div class="row">
                                <div class="text-primary">
                                    <hr>
                                </div>
                                @foreach($tagihan as $sppt) @endforeach
                                        <input type="hidden" width="20" name="nop" class="form-control" value="{{$sppt['NOP']}}" readonly>
                                        <input type="hidden" name="thnpajak" class="form-control w-1/4" value="{{$sppt['THNPAJAK']}}" readonly>
                                        <input type="hidden" width="20" name="pokok" class="form-control" value="{{$sppt['POKOK']}}">
                                        <input type="hidden" name="denda" class="form-control" value="{{$sppt['DENDA']}}">
                                        <input type="hidden" name="tagihan" class="form-control" value="{{$sppt['PBBAMOUNT']}}">
                                <div class="row">
                                    <div class="input-group input-group-static mb-4">
                                        <label for="exampleFormControlSelect1" class="ms-0">Tempat Pembayaran</label>
                                        <select class="form-control" name="tp">
                                            <option value="112">-- Pilih --</option>
                                            <option value="112">BPD DIY</option>
                                            <option value="999">Palingtop</option>
                                            <option value="POS">Kantor Pos</option>
                                            <option value="BNI">BNI</option>
                                            <option value="BNI">BRI</option>
                                            <option value="BNI">BRIS</option>
                                        </select>
                                        <input type="hidden" width="20" name="user_id" value="{{Auth::user()->name}}" class="form-control" readonly>
                                    </div>
                                    <div class="input-group input-group-static mb-4">
                                        <label for="exampleFormControlInput1" class="ms-0">NO RESI</label>
                                        <input type="text" width="20" name="noresi" class="form-control" placeholder="Isikan nomor resi">
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="input-group input-group-static my-2">
                                        <label>Date</label>
                                        <input type="date" class="form-control" name="tglbayar">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 mb-3">
                                        <input type="Submit" value="LUNASKAN" class="form-control btn btn-info">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection

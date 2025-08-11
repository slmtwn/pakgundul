@extends('layout.main')
@section('content')
    <div class="container-fluid py-0">
        <div class="row my-4">
            <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
                <div class="card">
                    <div class="card-body px-4 pb-2">
                        <form method="post" action="{{route('account.proccessAddSppt')}}">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6 text-lg-start px-3 py-1 text-bold">
                                    <i class="far fa-address-card"></i> Pendaftaran SPPT
                                </div>
                                <div class="text-primary">
                                    <hr>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">NOP</label>
                                        <input type="text" width="20" name="nop" class="form-control" id="exampleFormControlInput1" placeholder="Nop">
                                    </div>
                                    <div class="col-lg-4 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Nama</label>
                                        <input type="text" name="nama" class="form-control" id="exampleFormControlInput1" placeholder="Nama">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Luas Bumi</label>
                                        <input type="text" width="20" name="luas_tanah" class="form-control" id="exampleFormControlInput1" placeholder="Luas Bumi">
                                    </div>
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Luas Bangunan</label>
                                        <input type="text" name="luas_bng" class="form-control" id="exampleFormControlInput1" placeholder="Luas Bangunan">
                                    </div>
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">NJOP Bumi</label>
                                        <input type="text" width="20" name="njop_tanah" class="form-control" id="exampleFormControlInput1" placeholder="NJOP Bumi">
                                    </div>
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">NJOP Bangunan</label>
                                        <input type="text" name="njop_bng" class="form-control" id="exampleFormControlInput1" placeholder="NJOP Bangunan">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">NJOP Total</label>
                                        <input type="text" width="20" name="njop" class="form-control" id="exampleFormControlInput1" placeholder="NJOP Total">
                                    </div>
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label"> Tagihan</label>
                                        <input type="text" name="tagihan" class="form-control" id="exampleFormControlInput1" placeholder="Tagihan">
                                    </div>
                                    <div class="col-lg-2 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">User</label>
                                        <input type="text" width="20" name="user_id" value="{{Auth::user()->name}}" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 mb-3">
                                        <input type="Submit" value="DAFTAR" class="form-control btn btn-info">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

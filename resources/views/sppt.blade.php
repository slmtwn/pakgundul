@extends('layout.main')
@section('content')
{{--@dd($tagihan);--}}
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="card my-4">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                            <h6 class="text-white text-capitalize ps-3">Tagihan SPPT</h6>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center justify-content-center mb-0">
                                <tbody>
                                <tr>
                                    <td>
                                        <div class="row m-4 mt-2">
                                            <div class="col-md-6 mb-2">
                                                @if(session()->has('message'))
                                                    <div class="alert alert-danger text-white" role="alert">
                                                        {{session('message')}}
                                                    </div>
                                                @endif
                                                @if(session()->has('success'))
                                                        <div class="alert alert-success text-white" role="alert">
                                                            {{session('message')}}
                                                        </div>
                                                @endif
                                                <div class="form-group">
                                                    <form action="{{route('account.inquiry')}}" method="post">
                                                        @csrf
                                                        <div class="input-group input-group-outline my-3">
                                                            <input type="text" name="nop" class="form-control form-control-sm" placeholder="Masukan NOP dan Tahun">
                                                            <input type="submit" class="btn btn-primary mb-0 btn-group-sm" value="Cari Tagihan">
                                                        </div>
                                                        <p class="text-start mb-0 text-danger text-sm">@error('nop'){{$message}}@enderror</p>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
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

@endsection

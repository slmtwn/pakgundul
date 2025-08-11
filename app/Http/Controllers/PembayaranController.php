<?php

namespace App\Http\Controllers;

use App\Http\Controllers\response;
use App\Models\PembayaranModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class PembayaranController extends Controller
{
    public function getPembayaran()
    {
        $pembayaran = DB::table('DEVPBB.VW_PEMBAYARAN_SPPT')->limit(5)->get();
        return response()->json($pembayaran);
    }
}

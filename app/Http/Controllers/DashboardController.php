<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    //menampilkan dashboard
    public function index()
    {
        $title = 'Dashboard';
        $tps = DB::select("select BLN,BULAN, sum(pokok) as pokok, sum(denda) as denda from pbb.vw_bayar_bulan where tahun=TO_CHAR(SYSDATE,'YYYY') GROUP BY BLN,BULAN ORDER BY BLN");
        $labels = [];
        $pokok = [];
        $denda = [];
        foreach ($tps as $tp) {
            $labels[] = substr($tp->bulan, 0, 3);
            $pokok[] = $tp->pokok;
            $denda[] = $tp->denda;
        }

        $kal = DB::SELECT("SELECT * FROM PBB.VW_REAL_THD_KETETAPAN WHERE SELISIH <= 0");
        $labelkal = [];
        $ketetapan = [];
        $real = [];
        foreach ($kal as $k) {
            $labelkal[] = $k->kelurahan;
            $ketetapan[] = $k->ketetapan;
            $real[] = $k->pokokbayar;
        }

        $sebelum = DB::select("SELECT SUM(JML_SPPT_YG_DIBAYAR) as REALISASI FROM PBB.PEMBAYARAN_SPPT WHERE THN_PAJAK_SPPT='2025' AND TO_CHAR(TGL_PEMBAYARAN_SPPT,'YYYY-MM-DD') < TO_CHAR(SYSDATE,'YYYY-MM-DD')");
        $sekarang = DB::select("SELECT SUM(JML_SPPT_YG_DIBAYAR) as realisasi FROM PBB.PEMBAYARAN_SPPT WHERE THN_PAJAK_SPPT='2025' AND to_char(TGL_PEMBAYARAN_SPPT,'YYYY-MM-DD') = TO_CHAR(SYSDATE,'YYYY-MM-DD')");
        $totalrealisasi = DB::select("SELECT SUM(JML_SPPT_YG_DIBAYAR) realisasi FROM PBB.PEMBAYARAN_SPPT WHERE THN_PAJAK_SPPT='2025' AND to_char(TGL_PEMBAYARAN_SPPT,'YYYY') =TO_CHAR(SYSDATE,'YYYY')");
        $piutang = DB::select("SELECT SUM(PBB_YG_HARUS_DIBAYAR_SPPT) AS piutang FROM PBB.SPPT WHERE STATUS_PEMBAYARAN_SPPT='0' AND THN_PAJAK_SPPT='2025'");

        $tempatbayar = DB::select("SELECT
                                CASE KD_TP_DETIL
                                WHEN '112' THEN 'BPDDIY'
                                WHEN 'POS' THEN 'KANTOR POS'
                                WHEN '999' THEN 'PALINGTOP'
                                WHEN 'BRI' THEN 'BRI'
                                ELSE 'BNI'
                                END TP,
                                COUNT(*) STTS,
                                SUM(JML_SPPT_YG_DIBAYAR-DENDA_SPPT) POKOK,
                                SUM(DENDA_SPPT) DENDA,
                                SUM(JML_SPPT_YG_DIBAYAR) TOTAL
                                FROM PBB.PEMBAYARAN_SPPT
                                WHERE THN_PAJAK_SPPT='2025'
                                GROUP BY KD_TP_DETIL
                                ORDER BY STTS DESC
                                        ");

        $gagalupdate = DB::select("SELECT
                                            A.KD_PROPINSI||A.KD_DATI2||A.KD_KECAMATAN||A.KD_KELURAHAN||A.KD_BLOK||A.NO_URUT||A.KD_JNS_OP AS NOP,
                                            A.THN_PAJAK_SPPT AS TAHUNPAJAK,
                                            A.PBB_YG_HARUS_DIBAYAR_SPPT AS TAGIHAN,
                                            B.JML_SPPT_YG_DIBAYAR-B.DENDA_SPPT AS POKOK,
                                            B.DENDA_SPPT AS DENDA,
                                            B.JML_SPPT_YG_DIBAYAR AS TOTAL
                                        FROM
                                            PBB.SPPT A
                                        INNER JOIN
                                            PBB.PEMBAYARAN_SPPT B
                                            ON
                                                A.KD_KECAMATAN=B.KD_KECAMATAN AND
                                                A.KD_KELURAHAN=B.KD_KELURAHAN AND
                                                A.KD_BLOK=B.KD_BLOK AND
                                                A.NO_URUT=B.NO_URUT AND
                                                A.KD_JNS_OP=B.KD_JNS_OP AND
                                                A.THN_PAJAK_SPPT=B.THN_PAJAK_SPPT
                                        WHERE
                                            A.THN_PAJAK_SPPT=TO_CHAR(SYSDATE,'YYYY') AND
                                            A.STATUS_PEMBAYARAN_SPPT='0'");


        return view('dashboard')
            ->with('label', $labels)
            ->with('pokok', $pokok)
            ->with('denda', $denda)
            ->with('labelkal', $labelkal)
            ->with('ketetapan', $ketetapan)
            ->with('real', $real)
            ->with('sebelum', $sebelum)
            ->with('sekarang', $sekarang)
            ->with('totalrealisasi', $totalrealisasi)
            ->with('piutang', $piutang)
            ->with('tempatbayar', $tempatbayar)
            ->with('gagalupdate', $gagalupdate)
            ->with('title', $title);
    }
    public function sppt()
    {
        $title = 'Cari Tagihan SPPT';
        return view('sppt')->with('title', $title);
    }
    public function profile()
    {
        $title = 'Profile';
        $profile = DB::table('users')->where('id', Auth::user()->id)->get();
        return view('profile')->with('title', $title)->with('profile', $profile);
    }
    public function tagihan()
    {
        $title = 'Tagihan SPPT';
        return view('tagihan')->with('title', $title);
    }

    public function inquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nop' => 'required',
        ], [
            'nop.required' => 'NOP Harus diisi',
        ]);

        if ($validator->passes()) {
            $nop = $request->input('nop');
            $sppt = new Client();
            $auth_id = md5('getpalingtoptoppaling1245.' . date('Ymd') . $nop);
            $url = 'https://hth-payment.gunungkidulkab.go.id/pajak_daerah/getpbb/' . $auth_id . '/?user=palingtop&nop=' . $nop;
            $response = $sppt->request('GET', ($url));
            $dataSPPT = $response->getBody()->getContents();
            $dataSPPTArray = json_decode($dataSPPT, true);
            //            dd($dataSPPTArray,$auth_id);
            if ($dataSPPTArray['status'] == '0') {
                $tagihan = $dataSPPTArray['data'];
                return view('tagihan', ['tagihan' => $tagihan])->with('title', 'Tagihan');
            } else {
                return redirect()->route('account.sppt')->with('message', $dataSPPTArray['pesan']);
            }
        } else {
            return redirect()->route('account.sppt')->withInput()->withErrors($validator);
        }
    }
    public function payment(Request $request)
    {
        $username = "palingtop";
        $password = "toppaling1245.";
        $nop = $request->input('nop');
        $thn = $request->input('thnpajak');
        $auth_id = md5('post' . $username . $password . date('Ymd') . $nop . $thn);
        $url = 'https://hth-payment.gunungkidulkab.go.id/pajak_daerah/postpbb/' . $auth_id;

        $postpbb = Http::post($url, [
            'NOP' => $nop,
            'TAHUN' => $thn,
            'DENDA' => $request->input('denda'),
            'KD_BANK' => $request->input('tp'),
            'JML_BAYAR' => $request->input('tagihan'),
            'NO_RESI' => $request->input('noresi'),
            'USER' => 'palingtop',
        ]);
        if ($postpbb['status'] == 0) {
            $insertData = DB::table('payment_pbbs')->insert([
                'NOP' => $nop,
                'THNPAJAK' => $thn,
                'DENDA' => $request->input('denda'),
                'TP' => $request->input('tp'),
                'PEMBAYARAN' => $request->input('tagihan'),
                'NORESI' => $request->input('noresi'),
                'TGLBAYAR' => $request->input('tglbayar'),
            ]);
            if ($insertData) {
                return redirect()->route('account.pembayaran')->with('success', 'Pembayaran ' . $postpbb['pesan'] . ' dan data berhasil disimpan');
            } else {
                return redirect()->route('account.pembayaran')->with('success', 'Pembayaran ' . $postpbb['pesan'] . ' dan data Gagal disimpan');
            }
        } else {
            return redirect()->route('account.sppt')->with('message', $postpbb['pesan']);
        }
    }
    public function pembayaran()
    {
        $title = 'Daftar Pembayaran Tanggal ' . date('d-m-Y') . ' pada Tempat Pembayaran';
        $title2 = 'Pembayaran Terakhir';
        $pembayaran = DB::select("SELECT KODETP,TP, COUNT(*) as STTS, SUM(POKOK) as POKOK, SUM(DENDA) as DENDA, SUM(TOTAL) as TOTAL FROM PBB.VW_BAYAR_PBB
                        WHERE TO_CHAR(TGL_PEMBAYARAN_SPPT,'YYYY-MM-DD') = TO_CHAR(SYSDATE,'YYYY-MM-DD')
                        GROUP BY KODETP,TP");

        $total = DB::select("SELECT COUNT(*) AS TSTS, SUM(POKOK) AS TPOKOK, SUM(DENDA) AS TDENDA, SUM(TOTAL) TTOTAL FROM PBB.VW_BAYAR_PBB
                                WHERE TO_CHAR(TGL_PEMBAYARAN_SPPT,'YYYY-MM-DD') = TO_CHAR(SYSDATE,'YYYY-MM-DD')");

        $akhir = DB::select("SELECT * FROM PBB.VW_BAYAR_PBB WHERE ROWNUM<=4 ORDER BY TGL_PEMBAYARAN_SPPT DESC");

        return view('pembayaran', ['pembayaran' => $pembayaran], ['total' => $total])->with('title', $title)->with('akhir', $akhir)->with('title2', $title2);
    }


    public function lebihbayar()
    {
        $title = 'Daftar Lebih Bayar';
        $lebihbayar = DB::table('PBB.LBH_BYR')->paginate(15);
        return view('lebihbayar')
            ->with('title', $title)
            ->with('lebihbayar', $lebihbayar);
    }

    public function kurangbayar()
    {
        $title = 'Daftar Kurang Bayar';
        $kurangbayar = DB::table('PBB.KRG_BYR')->paginate(15);
        return view('kurangbayar')
            ->with('title', $title)
            ->with('kurangbayar', $kurangbayar);
    }
}

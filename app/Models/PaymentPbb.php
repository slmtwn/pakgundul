<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentPbb extends Model
{
    use HasFactory;
    protected $table = 'payment_pbbs';
    protected $fillable = [
        'nop',
        'thnpajak',
        'denda',
        'pembayaran',
        'tp',
        'noresi',
        'tglbayar'
    ];
}

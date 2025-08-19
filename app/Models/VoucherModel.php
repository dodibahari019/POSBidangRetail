<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class VoucherModel extends Model
{
    use HasFactory;
    public static function masterVoucher($statusProses, $idVoucher, $kodeVoucher, $rpVoucher, $tanggalInput, $state)
    {
        $x = DB::$state('EXEC masterVoucher ?, ?, ?, ?, ?', [$statusProses, $idVoucher, $kodeVoucher, $rpVoucher, $tanggalInput]);
        return $x;
    }
}

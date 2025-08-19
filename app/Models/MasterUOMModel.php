<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MasterUOMModel extends Model
{
    use HasFactory;
    public static function masterKemasan($statusProses, $idKemasan, $kemasan, $singkatanKemasan, $state)
    {
        $x = DB::$state('EXEC masterKemasan ?, ?, ?, ?', [$statusProses, $idKemasan, $kemasan, $singkatanKemasan]);
        return $x;
    }
}

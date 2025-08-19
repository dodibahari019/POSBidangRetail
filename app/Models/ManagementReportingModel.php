<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ManagementReportingModel extends Model
{
    use HasFactory;
    public static function ReportCenter($statusProses, $idReport, $jenisLaporan, $typeLaporan, $valueLaporan, $tanggalAwal, $tanggalAkhir, $state)
    {
        $x = DB::$state('EXEC ReportCenter ?, ?, ?, ?, ?, ?, ?', [$statusProses, $idReport, $jenisLaporan, $typeLaporan, $valueLaporan, $tanggalAwal, $tanggalAkhir]);
        return $x;
    }
}

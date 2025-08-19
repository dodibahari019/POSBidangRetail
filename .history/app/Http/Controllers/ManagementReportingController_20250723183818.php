<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManagementReportingModel;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class ManagementReportingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $state = 'select';
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        $tanggalHariIni = Carbon::now()->format('Y-m-d');
        $dataOfList = ManagementReportingModel::ReportCenter('DaftarLaporan', '', '', '', '', '', '', $state);
        return view('Menu.ManagementReporting.ReportFile.index', compact('dataOfList', 'username', 'tanggalHariIni', 'tipeUser'));
    }

    public function LaporanProductTerdaftar()
    {
        return view('Menu.ManagementReporting.ReportFile.tableProductTerdaftar');
    }
    public function isiLaporanProductTerdaftar(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanProductTerdaftar', '', '', '', '', $request->tanggalAwal, $request->tanggalAkhir, $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function LaporanJumlahUserTerdaftar()
    {
        return view('Menu.ManagementReporting.ReportFile.tableJumlahUserTerdaftar');
    }
    public function isiLaporanJumlahUserTerdaftar(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanJumlahUserTerdaftar', '', '', '', '', $request->tanggalAwal, $request->tanggalAkhir, $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function LaporanKategoriPenjualanTertinggi()
    {
        return view('Menu.ManagementReporting.ReportFile.tableKategoriPenjualanTertinggi');
    }
    public function isiLaporanKategoriPenjualanTertinggi(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanKategoriPenjualanTertinggi', '', '', '', '', '', '', $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function LaporanPenjualanPerTransaksi()
    {
        return view('Menu.ManagementReporting.ReportFile.tablePenjualanPerTransaksi');
    }

    public function isiLaporanPenjualanPerTransaksi(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanPenjualanPerTransaksi', '', '', '', '', $request->tanggalAwal, $request->tanggalAkhir, $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function LaporanVoucherTerdaftar()
    {
        return view('Menu.ManagementReporting.ReportFile.tableVoucherTerdaftar');
    }

    public function isiLaporanVoucherTerdaftar(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanVoucherTerdaftar', '', '', '', '', $request->tanggalAwal, $request->tanggalAkhir, $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function LaporanProductPenjualanTertinggi()
    {
        return view('Menu.ManagementReporting.ReportFile.tableProductPenjualanTertinggi');
    }

    public function isiLaporanProductPenjualanTertinggi(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanProductPenjualanTertinggi', '', '', '', '', '', '', $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function LaporanPerCaraBayar()
    {
        return view('Menu.ManagementReporting.ReportFile.tablePerCaraBayar');
    }

    public function isiLaporanPerCaraBayar(Request $request)
    {
        $state = 'select';
        $data = ManagementReportingModel::ReportCenter('LaporanPerCaraBayar', '', '', '', '', $request->tanggalAwal, $request->tanggalAkhir,, $state);
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

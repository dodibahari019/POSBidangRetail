<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DashboardModel;
use App\Models\SalesModel;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = session('authData')['username'];
        // $tipeUser = session('authData')['tipeUser'];
        $data = DashboardModel::masterUser('GetData4Dashboard', '', '', '', '', '', '', '', '', '', 1,'', 'select');
        $dataThatCashCompareVoucher = SalesModel::Sales('DashboardPembayaranPerTransaksi','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        $datCategoryHighQty = SalesModel::Sales('DashboardCategoryQtyTertinggi','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        $datProductHighQty = SalesModel::Sales('DashboardProductQtyTertinggi','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        $datUntungRugi = SalesModel::Sales('DashboardUntungRugi','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');

        if (count($data) != 0) {
            $RecentlyOfTotalSales = $data[0]->RecentlyOfTotalSales;
            $RecentlyOfTotalProduct = $data[0]->RecentlyOfTotalProduct;
            $RecentlyOfTotalUserTerdaftar = $data[0]->RecentlyOfTotalUserTerdaftar;
            $RecentlyOfTotalReport = $data[0]->RecentlyOfTotalReport;
        } else {
            $RecentlyOfTotalSales = 0;
            $RecentlyOfTotalProduct = 0;
            $RecentlyOfTotalUserTerdaftar = 0;
            $RecentlyOfTotalReport = 0;
        }

         // Extract data from $dataThatCashCompareVoucher
        $chartData = [];
        foreach ($dataThatCashCompareVoucher as $item) {
            $chartData[] = [
                'idSales' => $item->idSales,
                'rpCash' => $item->rpCash,
                'rpVoucher' => $item->rpVoucher
            ];
        }

        if (count($dataThatCashCompareVoucher) != 0) {
            $rpCashArray = array_column($dataThatCashCompareVoucher, 'rpCash'); // membuat array
            $rpVoucherArray = array_column($dataThatCashCompareVoucher, 'rpVoucher');

            $rpCash = array_sum($rpCashArray);
            $rpVoucher = array_sum($rpVoucherArray);
        } else {
            $rpCash = 0;
            $rpVoucher = 0;
        }

        $categoryQty = [];
        foreach ($datCategoryHighQty as $x) {
            $categoryQty[] = [
                'idProductHighCategory' => $x->idProductHighCategory,
                'namaKategori' => $x->namaKategori,
                'qtyKategori' => $x->qtyKategori
            ];
        }

        $productQty = [];
        foreach ($datProductHighQty as $y) {
            $productQty[] = [
                'idProductHighSale' => $y->idProductHighSale,
                'barcode' => $y->barcode,
                'namaProduct' => $y->namaProduct,
                'qtyProduct' => $y->qtyProduct
            ];
        }

        if (count($datProductHighQty) != 0) {
            $qtyHighPeoduct = array_column($datProductHighQty, 'qtyProduct'); // membuat array

            $qtyProductHigh = array_sum($qtyHighPeoduct);
        } else {
            $qtyProductHigh = 0;
        }

        $chartUntungRugi = [];
        foreach ($datUntungRugi as $profitOrNah) {
            $chartUntungRugi[] = [
                'idSales' => $profitOrNah->idSales,
                'hargaBeli' => $profitOrNah->hargaBeli,
                'hargaJual' => $profitOrNah->hargaJual,
                'Untung' => $profitOrNah->Untung
            ];
        }

        if (count($datUntungRugi) != 0) {
            $hargaBelix = array_column($datUntungRugi, 'hargaBeli');
            $hargaJualx = array_column($datUntungRugi, 'hargaJual');
            $Untungx = array_column($datUntungRugi, 'Untung');

            $hargaBeli = array_sum($hargaBelix);
            $hargaJual = array_sum($hargaJualx);
            $Untung = array_sum($Untungx);
        } else {
            $hargaBeli = 0;
            $hargaJual = 0;
            $Untung = 0;
        }

        return view('Main', compact('RecentlyOfTotalSales', 'RecentlyOfTotalProduct', 'RecentlyOfTotalUserTerdaftar', 'RecentlyOfTotalReport', 'chartData', 'rpCash', 'rpVoucher', 'categoryQty', 'productQty', 'qtyProductHigh', 'chartUntungRugi', 'hargaBeli', 'hargaJual', 'Untung', 'username', 'tipeUser'));
    }

    public function masterCategory(){
        return view('Menu.Master.Category.index');
    }

    public function masterUom(){
        return view('Menu.Master.UOM.index');
    }

    public function masterProduct(){
        return view('Menu.Master.Product.index');
    }

    public function transactionSales(){
        return view('Menu.Transaction.Sales.index');
    }

    public function managementReportingReportFile(){
        return view('Menu.ManagementReporting.ReportFile.index');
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

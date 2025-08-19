<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SettingUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManagementReportingController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\MasterCategoryController;
use App\Http\Controllers\MasterUOMController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MasterProductController;

Route::middleware('guest')->group(function(){
    Route::controller(AuthController::class)->group(function(){
        route::get('/login', 'index')->name('login');
        route::post('/login', 'login');

        route::get('/register', 'indexRegister');
        route::post('/register', 'storeRegister');
    });
});

Route::middleware(['user'])->group(function () {
    Route::middleware([RoleAdministrator::class])->group(function () {
        Route::controller(DashboardController::class)->group(function(){
            route::get('/', 'index')->name('dashboard');
        });

        Route::controller(SettingUserController::class)->group(function(){
            // MAIN
            route::get('/setting-user', 'index');

            // DATATABLE
            route::get('/setting-user/viewDataTable', 'viewDataTable');
            route::get('/setting-user/settingUserDataTable', 'settingUserDataTable');
            route::get('/setting-user/dataTableView', 'dataTableView');
            route::get('/setting-user/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/seting user/create', 'create');
            route::post('/seting user/store', 'store');
            route::get('/seting user/edit/{userId}', 'edit');
            route::put('/seting user/update/{userId}', 'update');
            route::delete('/setting-user/delete/{userId}', 'destroy');
        });

        Route::controller(VoucherController::class)->group(function(){
            // MAIN
            route::get('/master-voucher', 'index');

            // DATATABLE
            route::get('/master-voucher/viewDataTable', 'viewDataTable');
            route::get('/master-voucher/settingUserDataTable', 'settingUserDataTable');
            route::get('/master-voucher/dataTableView', 'dataTableView');
            route::get('/master-voucher/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/master-voucher/create', 'create');
            route::post('/master-voucher/store', 'store');
            route::get('/master-voucher/edit/{idVoucher}', 'edit');
            route::put('/master-voucher/update/{idVoucher}', 'update');
            route::delete('/master-voucher/delete/{idVoucher}', 'destroy');
        });

        Route::controller(MasterProductController::class)->group(function(){
            route::get('/master-product', 'index');
            route::get('/master-product/viewDataTable', 'viewDataTable');
            route::get('/master-product/productUserDataTable', 'productUserDataTable');
            route::get('/master-product/dataTableView', 'dataTableView');
            route::get('/master-product/isidataTableView', 'isidataTableView');

            //CRUD Product
            route::get('/master-product/create', 'create');
            route::post('/master-product/store', 'store');
            route::get('/master-product/edit/{idProduct}', 'edit');
            route::put('/master-product/update/{idProduct}', 'update');
            route::delete('/master-product/delete/{idProduct}', 'destroy');
        });

        Route::controller(MasterCategoryController::class)->group(function(){
            // MAIN
            route::get('/master-category', 'index');

            // DATATABLE
            route::get('/master-category/viewDataTable', 'viewDataTable');
            route::get('/master-category/masterCategoryDataTable', 'masterCategoryDataTable');
            route::get('/master-category/dataTableView', 'dataTableView');
            route::get('/master-category/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/master-category/create', 'create');
            route::post('/master-category/store', 'store');
            route::get('/master-category/edit/{idKategori}', 'edit');
            route::put('/master-category/update/{idKategori}', 'update');
            route::delete('/master-category/delete/{idKategori}', 'destroy');
        });

        Route::controller(MasterUOMController::class)->group(function(){
            // MAIN
            route::get('/master-uom', 'index');

            // DATATABLE
            route::get('/master-uom/viewDataTable', 'viewDataTable');
            route::get('/master-uom/masterUomDataTable', 'masterUomDataTable');
            route::get('/master-uom/dataTableView', 'dataTableView');
            route::get('/master-uom/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/master-uom/create', 'create');
            route::post('/master-uom/store', 'store');
            route::get('/master-uom/edit/{idKemasan}', 'edit');
            route::put('/master-uom/update/{idKemasan}', 'update');
            route::delete('/master-uom/delete/{idKemasan}', 'destroy');
        });
    });

    Route::middleware([RoleAdministrator::class])->group(function () {
        Route::controller(DashboardController::class)->group(function(){
            route::get('/', 'index')->name('dashboard');
        });

        Route::controller(SettingUserController::class)->group(function(){
            // MAIN
            route::get('/setting-user', 'index');

            // DATATABLE
            route::get('/setting-user/viewDataTable', 'viewDataTable');
            route::get('/setting-user/settingUserDataTable', 'settingUserDataTable');
            route::get('/setting-user/dataTableView', 'dataTableView');
            route::get('/setting-user/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/seting user/create', 'create');
            route::post('/seting user/store', 'store');
            route::get('/seting user/edit/{userId}', 'edit');
            route::put('/seting user/update/{userId}', 'update');
            route::delete('/setting-user/delete/{userId}', 'destroy');
        });

        Route::controller(VoucherController::class)->group(function(){
            // MAIN
            route::get('/master-voucher', 'index');

            // DATATABLE
            route::get('/master-voucher/viewDataTable', 'viewDataTable');
            route::get('/master-voucher/settingUserDataTable', 'settingUserDataTable');
            route::get('/master-voucher/dataTableView', 'dataTableView');
            route::get('/master-voucher/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/master-voucher/create', 'create');
            route::post('/master-voucher/store', 'store');
            route::get('/master-voucher/edit/{idVoucher}', 'edit');
            route::put('/master-voucher/update/{idVoucher}', 'update');
            route::delete('/master-voucher/delete/{idVoucher}', 'destroy');
        });

        Route::controller(MasterProductController::class)->group(function(){
            route::get('/master-product', 'index');
            route::get('/master-product/viewDataTable', 'viewDataTable');
            route::get('/master-product/productUserDataTable', 'productUserDataTable');
            route::get('/master-product/dataTableView', 'dataTableView');
            route::get('/master-product/isidataTableView', 'isidataTableView');

            //CRUD Product
            route::get('/master-product/create', 'create');
            route::post('/master-product/store', 'store');
            route::get('/master-product/edit/{idProduct}', 'edit');
            route::put('/master-product/update/{idProduct}', 'update');
            route::delete('/master-product/delete/{idProduct}', 'destroy');
        });

        Route::controller(MasterCategoryController::class)->group(function(){
            // MAIN
            route::get('/master-category', 'index');

            // DATATABLE
            route::get('/master-category/viewDataTable', 'viewDataTable');
            route::get('/master-category/masterCategoryDataTable', 'masterCategoryDataTable');
            route::get('/master-category/dataTableView', 'dataTableView');
            route::get('/master-category/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/master-category/create', 'create');
            route::post('/master-category/store', 'store');
            route::get('/master-category/edit/{idKategori}', 'edit');
            route::put('/master-category/update/{idKategori}', 'update');
            route::delete('/master-category/delete/{idKategori}', 'destroy');
        });

        Route::controller(MasterUOMController::class)->group(function(){
            // MAIN
            route::get('/master-uom', 'index');

            // DATATABLE
            route::get('/master-uom/viewDataTable', 'viewDataTable');
            route::get('/master-uom/masterUomDataTable', 'masterUomDataTable');
            route::get('/master-uom/dataTableView', 'dataTableView');
            route::get('/master-uom/isidataTableView', 'isidataTableView');

            //CRUD
            route::get('/master-uom/create', 'create');
            route::post('/master-uom/store', 'store');
            route::get('/master-uom/edit/{idKemasan}', 'edit');
            route::put('/master-uom/update/{idKemasan}', 'update');
            route::delete('/master-uom/delete/{idKemasan}', 'destroy');
        });
    });

    
    Route::controller(AuthController::class)->group(function(){
        Route::post('/logout',  'logout');
    });


    Route::controller(SalesController::class)->group(function(){
        route::get('/transaction-sales', 'index');

        //DATA TABLE
        route::get('/transaction-sales/viewDataTable', 'viewDataTable');
        route::get('/transaction-sales/salesDataTable', 'salesDataTable');
        route::get('/transaction-sales/loadDataTable', 'loadDataTable');

        // CRUD
        route::get('/transaction-sales/create', 'create');
        route::post('/transaction-sales/store', 'store');
        route::delete('/transaction-sales/delete/{idSalesTemp}', 'destroy');

        //
        route::get('/transaction-sales/findAndCheck', 'findAndCheck');
        route::post('/transaction-sales/payment', 'payment');

        // INSERT TO CHART
        route::post('/transaction-sales/checkOut', 'checkOut');

        // SEARCH PRODUCT
        route::get('/transaction-sales/searchProduct', 'searchProduct');

        // CETAK STRUK
        route::get('/transaction-sales/cetakStruk', 'cetakStruk');
    });

    Route::controller(ManagementReportingController::class)->group(function(){
        // MAIN
        route::get('/report-center', 'index');

        // DATATABLE
        route::get('/report-center/LaporanProductTerdaftar', 'LaporanProductTerdaftar');
        route::get('/report-center/isiLaporanProductTerdaftar', 'isiLaporanProductTerdaftar');
        route::get('/report-center/LaporanJumlahUserTerdaftar', 'LaporanJumlahUserTerdaftar');
        route::get('/report-center/isiLaporanJumlahUserTerdaftar', 'isiLaporanJumlahUserTerdaftar');
        route::get('/report-center/LaporanKategoriPenjualanTertinggi', 'LaporanKategoriPenjualanTertinggi');
        route::get('/report-center/isiLaporanKategoriPenjualanTertinggi', 'isiLaporanKategoriPenjualanTertinggi');
        route::get('/report-center/LaporanPenjualanPerTransaksi', 'LaporanPenjualanPerTransaksi');
        route::get('/report-center/isiLaporanPenjualanPerTransaksi', 'isiLaporanPenjualanPerTransaksi');
        route::get('/report-center/LaporanVoucherTerdaftar', 'LaporanVoucherTerdaftar');
        route::get('/report-center/isiLaporanVoucherTerdaftar', 'isiLaporanVoucherTerdaftar');
        route::get('/report-center/LaporanProductPenjualanTertinggi', 'LaporanProductPenjualanTertinggi');
        route::get('/report-center/isiLaporanProductPenjualanTertinggi', 'isiLaporanProductPenjualanTertinggi');
        route::get('/report-center/LaporanPerCaraBayar', 'LaporanPerCaraBayar');
        route::get('/report-center/isiLaporanPerCaraBayar', 'isiLaporanPerCaraBayar');
    });



    Route::controller(ProfileController::class)->group(function(){
        route::get('/profile', 'index');
    });


});

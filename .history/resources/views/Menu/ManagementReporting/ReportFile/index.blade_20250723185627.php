@extends('Component.Frame')
{{--
PEMBAGIAN TUGAS :
LOGIN - REGISTER - MIDDLEWARE - REPORT CENTER : GINTARA SAPUTRA (10123312)
DATABASE - DASHBOARD - SETTING USER - MASTER VOUCHER - SALES : DODI BAHARI (10123316)
PROFILE - MASTER KEMASAN - MASTER CATEGORY - LAPORAN : BARARTA HAMZA (10123343)
--}}
@section('Title')
PUSAT LAPORAN
@endsection
@section('TitleOfHeader')
PUSAT LAPORAN
@endsection
@section('Css')
<link rel="stylesheet" href="css/loader.css">
<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden;
    }

    #tabView-content-body, .container-fluid, .row, .card {
        height: calc(100% - 100px);
    }

    .card-body {
        height: calc(100vh - 200px);
        overflow-y: auto;
        scrollbar-width: none;
        scrollbar-color: transparent transparent;
    }

    .card-body::-webkit-scrollbar {
        width: 0px;
        scrollbar-width: none;
        background: transparent;
        display: none;
    }

    .card-body::-webkit-scrollbar-thumb {
        background: transparent;
        border-radius: 0px;
    }
</style>
@endsection
@section('tabView')
<div id="tabView-content-body" ></div>
@endsection
@section('BodySection')
  <div class="col-12">
    <div style="display: flex; flex-direction: row;">
      {{-- <div style="margin-right: 10px;">
        <button id="data-add-form-btn" action="/master-voucher/create" title="Data | Create Form" style="background-color: #087D02; color: #FFFF;" type="button" class="btn modal-crud"><i class="nav-icon fas fa-plus"></i> Create</button>
      </div> --}}
      <form class="windowForm" id="frmViewDataVoucher">
          @csrf
        <div style="display:flex; flex-direction:row; justify-content:flex-start;">
            <div style="margin-right:10px;">
                <input type="date" name="tanggalAwal" value="{{ $tanggalHariIni }}" class="form-control" style="width: 300px;">
            </div>
            <div style="margin-right:10px;">
                <input type="date" name="tanggalAkhir" value="{{ $tanggalHariIni }}" class="form-control" style="width: 300px;">
            </div>
            <div style="margin-right:10px;">
                <select nama="jenisLaporan" id="idjenisLaporan" class="form-control">
                    <option selected>Jenis Laporan</option>
                    @foreach ($dataOfList as $x)
                        <option value="{{ $x->valueLaporan }}">{{ $x->jenisLaporan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button hidden type="submit" id="idButtonVoid">Run</button>
      </form>
      <div>
        <button type="button" onclick="RunTheButtonSearch();" class="btn bg-gradient-primary"><i class="nav-icon fas fa-search"></i> Search</button>
      </div>
      </div>
    </div>
  <div id="loading" style="display: none; position: fixed; top: 50%; left: 50%; right: 50%; bottom: 50%; transform: translate(-50%, -50%); z-index: 9999;">
    <div class="spinner"></div>
  </div>
  <div class="col-12" style="margin-top: 15px;;">
    <div class="card">
      <div class="card-body" id="cardContentData">
        <div id="LaporanProductTerdaftar">
            @include('Menu.ManagementReporting.ReportFile.tableProductTerdaftar')
        </div>
        <div hidden id="LaporanJumlahUserTerdaftar">
            @include('Menu.ManagementReporting.ReportFile.tableJumlahUserTerdaftar')
        </div>
        <div hidden id="LaporanKategoriPenjualanTertinggi">
            @include('Menu.ManagementReporting.ReportFile.tableKategoriPenjualanTertinggi')
        </div>
        <div hidden id="LaporanPenjualanPerTransaksi">
            @include('Menu.ManagementReporting.ReportFile.tablePenjualanPerTransaksi')
        </div>
        <div hidden id="LaporanVoucherTerdaftar">
            @include('Menu.ManagementReporting.ReportFile.tableVoucherTerdaftar')
        </div>
        <div hidden id="LaporanProductPenjualanTertinggi">
            @include('Menu.ManagementReporting.ReportFile.tableProductPenjualanTertinggi')
        </div>
        <div hidden id="LaporanPerCaraBayar">
            @include('Menu.ManagementReporting.ReportFile.tablePerCaraBayar')
        </div>
      </div>
    </div>
  </div>
@endsection
@section('Javascript')
<script>
    var popupWindowArr = [
        {id:'data-add-form', title:'Add Form'},
        {id:'data-edit-form', title:'Edit Form'}
        ];
</script>
<script>
    var dataTableData = [
        {
            idTable : "#tableVoucherwe",
            tblColumns : [0, 1, 2,3 ],
            dom: 'Bfrtip',
            btnNames : ['excelHtml5', 'pdfHtml5', 'print'],
            url : "/report-center/settingUserDataTable",
            method : "GET",
            noBtnPrint: true,
            bPaginate: false,
            responsive: false,
            lengthChange: false,
            autoWidth: false,
            paging: true,
            searching: false,
            ordering: true,
            info: false,
        },
        {
            data:  [
                {data: 'DT_RowIndex', className: 'text-center'},
                {data: 'kodeVoucher',},
                {
                    data: 'rpVoucher',
                    className: 'text-right',
                    render: $.fn.dataTable.render.number('.', '.', ''),
                },
                {data: 'action', className: 'text-center', orderable: false, searchable: false},
            ]
        }
    ];
</script>
<script src="js/dataTableFc.js"></script>
<script src="js/CrudOfForm.js"></script>
<script>
     $(document).ready(function(){
        // var id = $('#cardContentData'),
        //     url = "/report-center/viewDataTable";
        // $.get(url, function(table) {
        //         $(id).html(table);
        //         // alert('ola');
        //         var val = {_token:'', value:'', method:'POST'}
        //         $(dataTableFc(dataTableData, val));
        // });
    })
</script>
<script>
    $(document).on("submit", "#frmViewDataVoucher", function(e) {
    e.preventDefault();
    var me = $(this),
    id = me.attr('id');
    var url = me.attr('action');
    var frmData = me.serialize();
    var valP = $('#' + id + ' select[name="jenisLaporan"]').val();
    var valQ = $('#' + id + ' input[name="tanggalAwal"]').val();
    var valR = $('#' + id + ' input[name="tanggalAkhir"]').val();

    let selectValue = $('#idjenisLaporan').val();
    // var not = {valP: valP}
    var not = {valP: valP, valQ: valQ, valR: valR}
    if (selectValue == "LaporanProductTerdaftar"){
        $('#LaporanProductTerdaftar').hidden = false;
        $('#LaporanVoucherTerdaftar').hidden = true;
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanProductPenjualanTertinggi').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $('#LaporanKategoriPenjualanTertinggi').hidden = true;
        $('#LaporanPenjualanPerTransaksi').hidden = true;
        $.get("/report-center/LaporanProductTerdaftar", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanProductTerdaftar(not));
        });
    }else if(selectValue == "LaporanJumlahUserTerdaftar"){
        $('#LaporanJumlahUserTerdaftar').hidden = false;
        $('#LaporanVoucherTerdaftar').hidden = true;
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanProductPenjualanTertinggi').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $('#LaporanKategoriPenjualanTertinggi').hidden = true;
        $('#LaporanPenjualanPerTransaksi').hidden = true;
        $.get("/report-center/LaporanJumlahUserTerdaftar", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanJumlahUserTerdaftar(not));
        });
    }else if(selectValue == "LaporanKategoriPenjualanTertinggi"){
        $('#LaporanKategoriPenjualanTertinggi').hidden = false;
        $('#LaporanVoucherTerdaftar').hidden = true;
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanProductPenjualanTertinggi').hidden = true;
        $('#LaporanJumlahUserTerdaftar').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $('#LaporanPenjualanPerTransaksi').hidden = true;
        $.get("/report-center/LaporanKategoriPenjualanTertinggi", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanKategoriPenjualanTertinggi(not));
        });
    }else if(selectValue == "LaporanPenjualanPerTransaksi"){
        $('#LaporanPenjualanPerTransaksi').hidden = false;
        $('#LaporanVoucherTerdaftar').hidden = true;
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanProductPenjualanTertinggi').hidden = true;
        $('#LaporanKategoriPenjualanTertinggi').hidden = true;
        $('#LaporanJumlahUserTerdaftar').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $.get("/report-center/LaporanPenjualanPerTransaksi", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanPenjualanPerTransaksi(not));
        });
    }else if(selectValue == "LaporanVoucherTerdaftar"){
        $('#LaporanVoucherTerdaftar').hidden = false;
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanProductPenjualanTertinggi').hidden = true;
        $('#LaporanPenjualanPerTransaksi').hidden = true;
        $('#LaporanKategoriPenjualanTertinggi').hidden = true;
        $('#LaporanJumlahUserTerdaftar').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $.get("/report-center/LaporanVoucherTerdaftar", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanVoucherTerdaftar(not));
        });
    }else if(selectValue == "LaporanProductPenjualanTertinggi"){
        $('#LaporanProductPenjualanTertinggi').hidden = false;
        $('#LaporanVoucherTerdaftar').hidden = true;
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanPenjualanPerTransaksi').hidden = true;
        $('#LaporanKategoriPenjualanTertinggi').hidden = true;
        $('#LaporanJumlahUserTerdaftar').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $.get("/report-center/LaporanProductPenjualanTertinggi", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanProductPenjualanTertinggi(not));
        });
    }else if(selectValue == "LaporanPerCaraBayar"){
        $('#LaporanPerCaraBayar').hidden = false;
        $('#LaporanProductPenjualanTertinggi').hidden = false;
        $('#LaporanVoucherTerdaftar').hidden = true;
        $('#LaporanPenjualanPerTransaksi').hidden = true;
        $('#LaporanKategoriPenjualanTertinggi').hidden = true;
        $('#LaporanJumlahUserTerdaftar').hidden = true;
        $('#LaporanProductTerdaftar').hidden = true;
        $.get("/report-center/LaporanPerCaraBayar", function(tbl) {
            $("#cardContentData").html(tbl);
            $(tblViewDataLaporanPerCaraBayar(not));
        });
    }else{
        Swal.fire({
            text: 'Harap Pilih Jenis Laporan!',
            icon: 'warning',
            confirmButtonColor: '#087D02',
            confirmButtonText: 'OK'
        })
    }
});

function tblViewDataLaporanProductTerdaftar(not) {
    var url = not == undefined ? "/report-center/isiLaporanProductTerdaftar" : "/report-center/isiLaporanProductTerdaftar?jenisLaporan=" + encodeURIComponent(not.valP) + "&tanggalAwal=" + encodeURIComponent(not.valQ) + "&tanggalAkhir=" + encodeURIComponent(not.valR);
    var table = $("#tableLaporanProductTerdaftar").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'barcode',},
            {data: 'namaProduct',},
            {data: 'namaKategori',},
            {data: 'namaKemasan',},
            {
                data: 'hargaBeli',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'hargaJual',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanProductTerdaftar_wrapper .col-md-6:eq(0)');
        }
    });
}

function tblViewDataLaporanJumlahUserTerdaftar(not) {
    var url = not == undefined ? "/report-center/isiLaporanJumlahUserTerdaftar" : "/report-center/isiLaporanJumlahUserTerdaftar?jenisLaporan=" + encodeURIComponent(not.valP) + "&tanggalAwal=" + encodeURIComponent(not.valQ) + "&tanggalAkhir=" + encodeURIComponent(not.valR);
    var table = $("#tableLaporanJumlahUserTerdaftar").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'username',},
            {data: 'fullName',},
            {data: 'email',},
            {data: 'noHp',},
            {data: 'isActive',},
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanJumlahUserTerdaftar_wrapper .col-md-6:eq(0)');
        }
    });
}

function tblViewDataLaporanKategoriPenjualanTertinggi(not) {
    var url = not == undefined ? "/report-center/isiLaporanKategoriPenjualanTertinggi" : "/report-center/isiLaporanKategoriPenjualanTertinggi?jenisLaporan=" + not.valP;
    var table = $("#tableLaporanKategoriPenjualanTertinggi").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'namaKategori',},
            {data: 'singkatanKategori',},
            {
                data: 'qtyKategori',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanKategoriPenjualanTertinggi_wrapper .col-md-6:eq(0)');
        }
    });
}

function tblViewDataLaporanPenjualanPerTransaksi(not) {
    var url = not == undefined ? "/report-center/isiLaporanPenjualanPerTransaksi" : "/report-center/isiLaporanPenjualanPerTransaksi?jenisLaporan=" + encodeURIComponent(not.valP) + "&tanggalAwal=" + encodeURIComponent(not.valQ) + "&tanggalAkhir=" + encodeURIComponent(not.valR);
    var table = $("#tableLaporanPenjualanPerTransaksi").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'barcode',},
            {data: 'namaProduct',},
            {data: 'kategori',},
            {
                data: 'qty',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {data: 'singkatanKemasan',},
            {
                data: 'hargaBeli',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'hargaJual',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {data: 'kodeVoucher',},
            {
                data: 'rpVoucher',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'rpCash',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'kembalian',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'UntungOrRugi',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanPenjualanPerTransaksi_wrapper .col-md-6:eq(0)');
        }
    });
}

function tblViewDataLaporanVoucherTerdaftar(not) {
    var url = not == undefined ? "/report-center/isiLaporanVoucherTerdaftar" : "/report-center/isiLaporanVoucherTerdaftar?jenisLaporan=" + encodeURIComponent(not.valP) + "&tanggalAwal=" + encodeURIComponent(not.valQ) + "&tanggalAkhir=" + encodeURIComponent(not.valR);
    var table = $("#tableLaporanVoucherTerdaftar").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'kodeVoucher',},
            {
                data: 'rpVoucher',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {data: 'Status',},
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanVoucherTerdaftar_wrapper .col-md-6:eq(0)');
        }
    });
}

function tblViewDataLaporanProductPenjualanTertinggi(not) {
    var url = not == undefined ? "/report-center/isiLaporanProductPenjualanTertinggi" : "/report-center/isiLaporanProductPenjualanTertinggi?jenisLaporan=" + not.valP;
    var table = $("#tableLaporanProductPenjualanTertinggi").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'barcode',},
            {data: 'namaProduct',},
            {
                data: 'qtyProduct',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanProductPenjualanTertinggi_wrapper .col-md-6:eq(0)');
        }
    });
}

function tblViewDataLaporanPerCaraBayar(not) {
    var url = not == undefined ? "/report-center/isiLaporanPerCaraBayar" : "/report-center/isiLaporanPerCaraBayar?jenisLaporan=" + encodeURIComponent(not.valP) + "&tanggalAwal=" + encodeURIComponent(not.valQ) + "&tanggalAkhir=" + encodeURIComponent(not.valR);
    var table = $("#tableLaporanPerCaraBayar").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'idSales',},
            {
                data: 'rpCash',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'rpVoucher',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
            {
                data: 'Total',
                className: 'text-right',
                render: $.fn.dataTable.render.number('.', '.', ''),
            },
        ],
        "dom": 'Bfrtip',
        "buttons": [
            'excelHtml5',
            'pdfHtml5',
            'print'
        ],
        "paging": false,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableLaporanPerCaraBayar_wrapper .col-md-6:eq(0)');
        }
    });
}
</script>
<script>
    $(document).on("click",".modal-crud", function(e){
        var me = $(this),
            size = {height: 385, width: 450}
            popUpWindow(me,size);
    })
</script>
<script>
    function FillTheVoid(x){
  document.getElementById('idFillTheVoid').value = x
}

function RunTheButtonSearch(){
  document.getElementById('idButtonVoid').click();
}

function EnterRunningNow(event){
  if (event.key == 'Enter' || event.keyCode == 13){
    RunTheButtonSearch();
  }
}
</script>
<!-- JS popupwindow -->
<script src="js/popupWindow.js"></script>
@endsection

@extends('Component.Frame')
{{--
PEMBAGIAN TUGAS :
LOGIN - REGISTER - MIDDLEWARE - REPORT CENTER : GINTARA SAPUTRA (10123312)
DATABASE - DASHBOARD - SETTING USER - MASTER VOUCHER - SALES : DODI BAHARI (10123316)
PROFILE - MASTER KEMASAN - MASTER CATEGORY - LAPORAN : BARARTA HAMZA (10123343)
--}}
@section('Title')
SALES
@endsection
@section('TitleOfHeader')
SALES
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
        height: calc(100% - 120px); /*enough*/
    }

    .card-body {
        height: calc(100vh - 110px);
        overflow-y: auto;
        /* scrollbar-width: thin; Firefox */
        scrollbar-width: none;
        scrollbar-color: transparent transparent; /* Firefox */
    }

    .card-body::-webkit-scrollbar {
        width: 0px; /* Safari and Chrome */
        scrollbar-width: none;
        background: transparent; /* Safari and Chrome */
        display: none;
    }

    .card-body::-webkit-scrollbar-thumb {
        background: transparent; /* Safari and Chrome */
        border-radius: 0px; /* Safari and Chrome */
    }

    .produk-wrapper {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: flex-start;
  align-items: flex-start;
  margin-top: -50px;
  margin-bottom: 20px;
  max-height: 100%;
  width: 100%; /* atau pakai calc kalau memang dibutuhkan */
}

</style>
@endsection
@section('tabView')
<div id="tabView-content-body" ></div>
@endsection
@section('BodySection')
<div class="row">
    <div class="col-5">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <!-- Default box -->
            <div class="card">
              <div class="card-header" style="background-color: #2F3439;">
                <h3 class="card-title" style="font-weight: bold;">Daftar Produk</h3>
              </div>
              <div class="card-body">
                <div id="Id4Loader" class="loader"></div>
                <div class="row" style="justify-content: space-between;">
                <input type="text" onkeydown="EnterThisSearchingInputButton(event)" oninput="FollowThisStuff(this.value)" onkeydown="(event)" class="form-control col-9">
                <button type="submit" onclick="JustRuThisStuff()" id="IdButtonSearchIknow" class="btn bg-gradient-primary col-2" style="height: 40px;"><i class="nav-icon fas fa-search"></i></button>
                <form hidden class="windowForm" id="frmViewDataSearch" action="/transaction-sales/searchProduct">
                    <input type="text" name="barcode" id="idBarcodeInput" class="form-control col-9">
                    <button type="submit" id="IdButtonSubmitSearch" class="btn bg-gradient-primary col-2" style="height: 40px;"><i class="nav-icon fas fa-search"></i></button>
                </form>
                <div id="CatalogId" class="row" style="display: flex; justify-content:space-between; flex-direction: space-between; margin-top:-50px; margin-bottom:20px; width: calc(100vh - 210px)">
                    @foreach ($dataOfProduct as $dt)
                    <div style="background-color: #454D55; height: auto; width: 200px; border-radius: 10px; margin-top: 10px;">
                        <div style="text-align: center;"
                            onclick="TapThisProduct('{{ $dt->barcode }}', '{{ $dt->namaProduct }}', '{{ $dt->kategori }}', '{{ $dt->singkatanKemasan }}', '{{ $dt->stockAkhir }}', '{{ $dt->hargaBeli }}', '{{ $dt->hargaJual }}')"
                            data-toggle="modal" data-target="#modalProductView">
                            <img src="../../file/Wood.jpeg" style="width: 190px; height: 120px; border-radius: 10px; margin-top: 5px;">
                        </div>
                        <div>
                          <hr style="border: 2px solid #343A40; margin-top: 10px;"/>
                          <p style="margin: -15px 8px 5px 8px; font-weight: bold;">{{ $dt->barcode }}</p>
                        </div>
                        <div>
                          <p style="margin: -2px 8px 5px 8px;">{{ $dt->namaProduct }}</p>
                        </div>
                        <div style="display: flex; justify-content:space-between;">
                            <div>
                                <div>
                                    <p style="margin: -2px 8px 5px 8px;">{{number_format($dt->stockAkhir,0,',' , '.')}}</p>
                                </div>
                                <div>
                                    <p style="margin: -2px 8px 5px 8px;">Rp{{number_format($dt->hargaJual,0,',' , '.')}}</p>
                                </div>
                            </div>
                            <div hidden>
                                <form action="/transaction-sales/checkOut" class="windowForm postClassSales" id="IDFormSalesProduct{{ $dt->barcode }}" dataTableId="#IDTableSalesProduct" method="post">
                                    @csrf
                                    <input value="{{ $dt->barcode }}" name="barcode">
                                    <input value="{{ $dt->namaProduct }}" name="namaProduct">
                                    <input value="{{ $dt->kategori }}" name="kategori">
                                    <input value="{{ $dt->singkatanKemasan }}" name="singkatanKemasan">
                                    <input value="{{ $dt->levelKemasan }}" name="levelKemasan">
                                    <input value="{{ $dt->konversi }}" name="konversi">
                                    <input value="{{ $dt->stockAwal }}" name="stockAwal">
                                    <input value="{{ $dt->stockAkhir }}" name="stockAkhir">
                                    <input value="{{ $dt->hargaBeli }}" name="hargaBeli">
                                    <input value="{{ $dt->hargaJual }}" name="hargaJual">
                                    <button type="submit" id="idCheckOutButton">Button</button>
                                </form>
                            </div>
                            <div id="idButtonProduct" style="justify-content:center; text-align:center; align-items:center">
                                <button onclick="CheckOutThisStuff('{{ $dt->barcode }}')" style="background-color: #2F3439; border: none; border-radius: 50%; margin-right:10px; width: 50px; height: 50px; display: flex; justify-content: center; align-items: center;">
                                    <i class="nav-icon fas fa-plus" style="color: #ffffff;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                  </div>
                  <div hidden id="CatalogIdSearch" class="row produk-wrapper" style="display: flex; justify-content:space-between; margin-top:-50px; margin-bottom:20px; width: calc(100vh - 210px)">
                  </div>
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">

              </div>
              <div class="modal fade" id="modalProductView" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog" style="display: flex; justify-content: center; border-radius: 10px; align-items: center; min-height: 50%; min-width: 50%;">
                  <div class="modal-content" style="border-radius: 10px;">
                    <div class="modal-headerX" style="padding: 10px; background-color:#2F3439; border-radius: 10px 10px 0px 0px;">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-bodyX" style="padding: 10px; display:flex; justify-content: row;">
                        <div style="align-content: center; align-items:center;">
                            <img src="../../file/Wood.jpeg" style="width: 230px; height: 150px; border-radius: 10px; margin-top: 5px;">
                        </div>
                        <div style="margin-left: 20px; width: 100%">
                            <table border="0" style="width: 100%;">
                                <tr>
                                    <td>Barcode</td>
                                    <td>:</td>
                                    <th style="color: #007bff" id="barcodeId"></th>
                                </tr>
                                <tr>
                                    <td>Nama Produk</td>
                                    <td>:</td>
                                    <th id="namaProductId"></th>
                                </tr>
                                <tr>
                                    <td>Kategori</td>
                                    <td>:</td>
                                    <th id="kategoriId"></th>
                                </tr>
                                <tr>
                                    <td>Kemasan</td>
                                    <td>:</td>
                                    <th id="singkatanKemasanId"></th>
                                </tr>
                                <tr>
                                    <td>Stok</td>
                                    <td>:</td>
                                    <th id="stockAkhirId"></th>
                                </tr>
                                <tr>
                                    <td>Harga Beli</td>
                                    <td>:</td>
                                    <th id="hargaBeliId"></th>
                                </tr>
                                <tr>
                                    <td>Harga Jual</td>
                                    <td>:</td>
                                    <th id="hargaJualId"></th>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footerx" style="padding: 10px; background-color:#2F3439; border-radius: 0px 0px 10px 10px;">
                        <button type="button" class="close">
                            <span aria-hidden="true">&nbsp;</span>
                        </button>
                    </div>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
              </div>
              <!-- /.card-footer-->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div>
    </div>
    <div class="col-7">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <!-- Default box -->
            <div class="card">
              <div class="card-header" style="background-color: #2F3439;">
                <h3 class="card-title" style="font-weight: bold;">Pembayaran</h3>
              </div>
              <div class="card-body" style="overflow-y: auto;">
                <div class="table table-striped files" id="previews" style="margin-bottom: 20px;">
                  <div id="template" class="row mt-2 ml-0" style="justify-content: space-between;">
                    <div class="col-3 d-flex align-items-center" style="justify-content: flex-end; background-color: #2F3439;">
                        <div style="font-weight: bold; font-size: large;" id="IDQTY">
                          {{number_format($qty,0,',' , '.')}} PCS
                        </div>
                    </div>
                    <div class="col-5 d-flex align-items-center" style="justify-content: flex-end; background-color: #2F3439;">
                      <div style="font-weight: bold; font-size: large;" id="IDTOTAL">
                        Rp{{number_format($TotalPerBarang,0,',' , '.')}},-
                      </div>
                     </div>
                  <div class="col-auto d-flex align-items-center" style="justify-content: flex-end;">
                      <div class="btn-group">
                        <button type="button" onclick="CheckDataCheckOut()" class="btn btn-warning" title="Payment Form" data-dz-remove style="height: 50px; font-weight: bold;">
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <i class="fas fa-money-bill"></i>
                          <span>BAYAR</span>
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </button>
                        <button hidden type="button" class="btn btn-warning modal-crud" id="data-add-form-btn" action="/transaction-sales/create" title="Payment Form" data-dz-remove style="height: 50px; font-weight: bold;">
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <i class="fas fa-money-bill"></i>
                            <span>PAY HIDDEN</span>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div id="Id4LoaderDataTable" class="loaderDataTable"></div>
                <div id="idTableSalesOrder" style="margin-top: -15px;">
                    @include('Menu.Transaction.Sales.table')
                </div>
                <div class="col-12 mt-3 d-flex align-items-center" style="display: flex; flex-direction: space-between; justify-content: space-between; background-color: #2F3439;">
                  <div style="font-weight: bold; font-size: large; justify-content: flex-start;">
                    Total Qty
                  </div>
                  <div style="font-weight: bold; font-size: large; justify-content: flex-end;" id="IDQTY2">
                    {{number_format($qty,0,',' , '.')}} Pcs
                  </div>
                </div>
                {{-- <div class="col-12 mt-2 d-flex align-items-center" style="display: flex; flex-direction: space-between; justify-content: space-between; background-color: #2F3439;">
                    <div style="font-weight: bold; font-size: large; justify-content: flex-start;">
                      Discount
                    </div>
                    <div style="font-weight: bold; font-size: large; justify-content: flex-end;">
                      2 %
                    </div>
                  </div> --}}
                <div class="col-12 mt-2 d-flex align-items-center" style="display: flex; flex-direction: space-between; justify-content: space-between; background-color: #2F3439;">
                  <div style="font-weight: bold; font-size: large; justify-content: flex-start;">
                    Total Bayar
                  </div>
                  <div style="font-weight: bold; font-size: large; justify-content: flex-end;" id="IDTOTAL2">
                    Rp{{number_format($TotalPerBarang,0,',' , '.')}},-
                  </div>
                </div>
                {{-- <div class="col-12 mt-3 align-items-center" style="display: flex; flex-direction: space-between; margin:0; padding:0; justify-content: flex-end;">
                    <div style="font-weight: bold; font-size: large; justify-content:flex-end;">
                        <button type="button" onclick="CheckDataCheckOut()" class="btn btn-danger" title="Payment Form" data-dz-remove style="height: 40px; font-weight: bold;">
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <i class="fas fa-trash"></i>
                            <span>CLEAR</span>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </button>
                    </div>
                </div> --}}
              </div>
              <!-- /.card-body -->
              <div class="card-footer">

              </div>
              <!-- /.card-footer-->
            </div>
            <!-- /.card -->
          </div>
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
            idTable : "#IDTableSalesProduct",
            tblColumns : [0, 1, 2, 3],
            // dom: 'Bfrtip',
            btnNames : [],
            url : "/transaction-sales/salesDataTable",
            method : "GET",
            noBtnPrint: false,
            bPaginate: false,
            responsive: false,
            lengthChange: false,
            autoWidth: false,
            paging: false,
            searching: false,
            ordering: false,
            info: false,
        },
        {
            data:  [
                {data: 'barcode',},
                {data: 'namaProduct',},
                {
                    data: 'qty',
                    className: 'text-right',
                    render: $.fn.dataTable.render.number('.', '.', ''),
                },
                {data: 'singkatanKemasan',},
                {
                    data: 'hargaJual',
                    className: 'text-right',
                    render: $.fn.dataTable.render.number('.', '.', ''),
                },
                {
                    data: 'TotalPerBarang',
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
        var id = $('#idTableSalesOrder'),
            url = "/transaction-sales/viewDataTable";
        $.get(url, function(table) {
            $(id).html(table);
            $("#Id4LoaderDataTable").show();
            // alert('ola');
            var val = {_token:'', value:'', method:'POST'}
            setTimeout(() => {
                $("#Id4LoaderDataTable").hide();
                $(dataTableFc(dataTableData, val));
            },1000)
        });
    })
</script>
<script>
$(document).on("submit", "#frmViewDataSearch", function(e) {
    e.preventDefault();
    var me = $(this),
    url = me.attr('action'),
    frmData = me.serialize();
    $("#Id4Loader").show();
    document.getElementById('CatalogId').hidden = true;
    document.getElementById('CatalogIdSearch').hidden = true;

    $.ajax({
        url: url,
        method: 'GET',
        data: frmData,
        success: function(response) {
            if ((response.data).length == 0){
                Swal.fire({
                    text: 'Data That You Find Are Nothing',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else{
                renderProducts(response.data);
            }

        },
        error: function(xhr) {
            console.error(xhr.responseText);
        },
        complete: function() {
            $("#Id4Loader").hide();
            document.getElementById('CatalogIdSearch').hidden = false;
        }
    });
});

function renderProducts(products) {
    var html = '';
    $.each(products, function(index, product) {
        html += `
        <div style="background-color: #454D55;
  width: 200px;
  min-height: 270px;
  border-radius: 10px;
  padding-bottom: 10px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  margin-top: 10px;">
            <div style="text-align: center;"
                onclick="TapThisProduct('${product.barcode}', '${product.namaProduct}', '${product.kategori}', '${product.singkatanKemasan}', '${product.stockAkhir}', '${product.hargaBeli}', '${product.hargaJual}')"
                data-toggle="modal" data-target="#modalProductView">
                <img src="../../file/Wood.jpeg" style="width: 190px; height: 120px; border-radius: 10px; margin-top: 5px;">
            </div>
            <div>
              <hr style="border: 2px solid #343A40; margin-top: 10px;"/>
              <p style="margin: -15px 8px 5px 8px; font-weight: bold;">${product.barcode}</p>
            </div>
            <div>
              <p style="margin: -2px 8px 5px 8px;">${product.namaProduct}</p>
            </div>
            <div style="display: flex; justify-content:space-between;">
                <div>
                    <div>
                        <p style="margin: -2px 8px 5px 8px;">${product.stockAkhir}</p>
                    </div>
                    <div>
                        <p style="margin: -2px 8px 5px 8px;">Rp${product.hargaJual}</p>
                    </div>
                </div>
                <div hidden>
                    <form action="/transaction-sales/checkOut" class="windowForm postClassSales" id="IDFormSalesProduct${product.barcode}" dataTableId="#IDTableSalesProduct" method="post">
                        @csrf
                        <input value="${product.barcode}" name="barcode">
                        <input value="${product.namaProduct}" name="namaProduct">
                        <input value="${product.kategori}" name="kategori">
                        <input value="${product.singkatanKemasan}" name="singkatanKemasan">
                        <input value="${product.levelKemasan}" name="levelKemasan">
                        <input value="${product.konversi}" name="konversi">
                        <input value="${product.stockAwal}" name="stockAwal">
                        <input value="${product.stockAkhir}" name="stockAkhir">
                        <input value="${product.hargaBeli}" name="hargaBeli">
                        <input value="${product.hargaJual}" name="hargaJual">
                        <button type="submit" id="idCheckOutButton">Button</button>
                    </form>
                </div>
                <div id="idButtonProduct" style="justify-content:center; text-align:center; align-items:center">
                    <button onclick="CheckOutThisStuff('${product.barcode}')" style="background-color: #2F3439; border: none; border-radius: 50%; margin-right:10px; width: 50px; height: 50px; display: flex; justify-content: center; align-items: center;">
                        <i class="nav-icon fas fa-plus" style="color: #ffffff;"></i>
                    </button>
                </div>
            </div>
        </div>`;
    });
    $('#CatalogIdSearch').html(html);
}
</script>
<script>
    $(document).on("click",".modal-crud", function(e){
        var me = $(this),
            size = {height: 480, width: 700}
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
    $('#IdButtonSubmitSearch').click();
  }
}

function TapThisProduct(barcode, namaProduct, kategori, singkatanKemasan, stockAkhir, hargaBeli, hargaJual){
    document.getElementById("barcodeId").innerText = barcode
    document.getElementById("namaProductId").innerText = namaProduct
    document.getElementById("kategoriId").innerText = kategori
    document.getElementById("singkatanKemasanId").innerText = singkatanKemasan
    document.getElementById("stockAkhirId").innerText = stockAkhir
    document.getElementById("hargaBeliId").innerText = hargaBeli
    document.getElementById("hargaJualId").innerText = hargaJual
    console.log('success');
}
</script>
<script>
    function EnterThisSearchingInputButton(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            JustRuThisStuff();
        }
    }
    function JustRuThisStuff(){
        document.getElementById('IdButtonSubmitSearch').click();
    }

    function FollowThisStuff(e){
        document.getElementById('idBarcodeInput').value = e;
    }
   function CheckOutThisStuff(barcode) {
        let formId = "#IDFormSalesProduct" + barcode;
        $(formId).submit();
    }

    $(document).on("submit", ".postClassSales", function (event) {
        event.preventDefault();
        var me = $(this);
        let href = me.attr("action");
        var form = $(".postClassSales");
        let formData = me.serialize();
        let table = $("#tableResult").attr("action");
        var windowId = me.closest('.windowContainer').first().attr('windowId');
        var tableAttr = me.attr('dataTableId');
        var tableId = $(tableAttr);
        var dataTable = $("#table").DataTable();
        form.find(".help-block").remove();
        form.find(".form-floating").removeClass("has-error");
        $("#Id4LoaderDataTable").show();
        $.ajax({
            type: "post",
            url: href,
            data: formData,
            success: function (result) {
                tableId.DataTable().draw(false);
                $('#'+windowId+"").PopupWindow('close');
                tableId.DataTable().ajax.reload(null, false);
                $("#formModal").modal("hide");
                Swal.fire({
                    confirmButtonColor: "rgba(10, 161, 48, 0.986)",
                    title: "Success!",
                    text: "Data Has Been Added",
                    icon: "success",
                    timer : 1000
                });
            },
            error: function (xhr) {
                var res = xhr.responseJSON;
                // console.log('ini error',res);
                if ($.isEmptyObject(res) == false) {
                    $.each(res.errors, function (key, value) {
                        $("#" + key)
                            Swal.fire({
                                icon: "error",
                                title: "Opps!",
                                text: value,
                                confirmButtonColor: "rgba(10, 161, 48, 0.986)",
                                timer: 1500
                            })
                    });
                }
            },
            complete : function(){
                ReloadDataOfShit();
                $("#Id4LoaderDataTable").hide();
            }
        });
    });

    function ReloadDataOfShit(){
        url = "/transaction-sales/loadDataTable";
        $.get(url, function(response) {
            // KALAU LOCALSTRING TANPA ISI id-ID AKAN KOMA NANTI FORMAT RUPIAHNYA
            $('#IDQTY').text(`${response.qty.toLocaleString('id-ID')} PCS`);
            $('#IDQTY2').text(`${response.qty.toLocaleString('id-ID')} PCS`);
            $('#IDTOTAL').text(`Rp${response.TotalPerBarang.toLocaleString('id-ID')},-`);
            $('#IDTOTAL2').text(`Rp${response.TotalPerBarang.toLocaleString('id-ID')},-`);
        });
    }

    function CheckDataCheckOut(){
        let check = document.getElementById('IDTOTAL').innerText;
        let number = check.match(/\d+/g);
        let damn = number ? parseInt(number.join(''), 10) : 0;
        if(damn == 0){
            Swal.fire({
                icon: "warning",
                title: "Oops...",
                text: 'Tidak Ada Barang Yang Perlu Dibayar!',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else{
            document.getElementById('data-add-form-btn').click();
        }
    }
</script>
<!-- JS popupwindow -->
<script src="js/popupWindow.js"></script>
@endsection

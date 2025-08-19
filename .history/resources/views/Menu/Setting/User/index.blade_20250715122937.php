@extends('Component.Frame')
{{--
PEMBAGIAN TUGAS :
LOGIN - REGISTER - MIDDLEWARE - REPORT CENTER : GINTARA SAPUTRA (10123312)
DATABASE - DASHBOARD - SETTING USER - MASTER VOUCHER - SALES : DODI BAHARI (10123316)
PROFILE - MASTER KEMASAN - MASTER CATEGORY - LAPORAN : BARARTA HAMZA (10123343)
--}}
@section('Title')
SETTING USER
@endsection
@section('TitleOfHeader')
SETTING USER
@endsection
@section('Css')

@endsection
@section('tabView')
<div id="tabView-content-body" ></div>
@endsection
@section('BodySection')
<div class="col-12">
    <div style="display: flex; flex-direction: row;">
      <div style="margin-right: 10px;">
        <button id="data-add-form-btn" action="/seting user/create" title="Data | Create Form" style="background-color: #087D02; color: #FFFF;" type="button" class="btn modal-crud" data-toggle="modal" data-target="#modalCRUDUser"><i class="nav-icon fas fa-plus"></i> Create</button>
      </div>
      <div style="margin-right: 10px;">
        <input type="text" onkeydown="(event)" oninput="FillTheVoid(this.value)" class="form-control" style="width: 300px;">
      </div>
      <div>
        <button type="button" onclick="RunTheButtonSearch();" class="btn bg-gradient-primary"><i class="nav-icon fas fa-search"></i> Search</button>
      </div>
      <div hidden>
        <form class="windowForm" id="frmViewData">
            @csrf
            <div class="form-group mt-2">
                <div class="input-group">
                    <input type="text" name="userName" class="form-control" id="idFillTheVoid" placeholder="cari Supplier" style="text-transform:uppercase;" autocomplete="off">
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn btn-warning" id="idButtonVoid">View Data</button>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
  <div id="loading" style="display: none; position: fixed; top: 50%; left: 50%; right: 50%; bottom: 50%; transform: translate(-50%, -50%); z-index: 9999;">
    <div class="spinner"></div>
  </div>
  <div class="col-12" style="margin-top: 15px;;">
    <div class="card">
      <div class="card-body" id="cardContentData">
        @include('Menu.Setting.User.table')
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
            idTable : "#tableUser",
            tblColumns : [0, 1, 2,3 ],
            // dom: 'Bfrtip',
            // btnNames : ['excelHtml5', 'pdfHtml5', 'print'],
            url : "/setting-user/settingUserDataTable",
            method : "GET",
            noBtnPrint: true,
            bPaginate: true,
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
                {data: 'username',},
                {data: 'full_name',},
                {data: 'email',},
                {data: 'phone_number',},
                // {data: 'address',},
                {data: 'isActive',},
                {data: 'TipeUser'},
                {data: 'action', className: 'text-center', orderable: false, searchable: false},
            ]
        }
    ];
</script>
<script src="js/dataTableFc.js"></script>
<script src="js/CrudOfForm.js"></script>
<script>
     $(document).ready(function(){
        var id = $('#cardContentData'),
            url = "/setting-user/viewDataTable";
        $.get(url, function(table) {
                $(id).html(table);
                // alert('ola');
                var val = {_token:'', value:'', method:'POST'}
                $(dataTableFc(dataTableData, val));
        });
    })
</script>
<script>
    $(document).on("submit", "#frmViewData", function(e) {
    e.preventDefault();
    var me = $(this),
        id = me.attr('id');
    var url = me.attr('action');
    var frmData = me.serialize();
    var valP = $('#' + id + ' input[name="userName"]').val();
    var not = {valP: valP}
    $.get("/setting-user/dataTableView", function(tbl) {
        $("#cardContentData").html(tbl);
        $(tblViewDataSupp(not));
    });
});

function tblViewDataSupp(not) {
    var url = not == undefined ? "/setting-user/isidataTableView" : "/setting-user/isidataTableView?userName=" + not.valP;
    var table = $("#tableUser").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "searching": false,
        "destroy": true,
        "columns": [
            {data: 'DT_RowIndex', className: 'text-center'},
            {data: 'username'},
            {data: 'full_name'},
            {data: 'email'},
            {data: 'phone_number'},
            // {data: 'address'},
            {data: 'isActive'},
            {data: 'TipeUser'},
            {data: 'action', className: 'text-center', orderable: false, searchable: false}
        ],
        // "dom": 'Bfrtip',
        // "buttons": [
        //     'excelHtml5',
        //     'pdfHtml5',
        //     'print'
        // ],
        "paging": true,
        "ordering": true,
        "info": false,
        "ajax": url,
        "initComplete": function(settings, json) {
            table.buttons().container().appendTo('#tableUser_wrapper .col-md-6:eq(0)');
        }
    });
}
</script>
<script>
    $(document).on("click",".modal-crud", function(e){
        var me = $(this),
            size = {height: 580, width: 700}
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

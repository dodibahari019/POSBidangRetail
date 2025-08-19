<div class="table table-striped files" id="previews" style="margin:0px; padding: 0px;">
    <div id="template" class="ml-0" style="justify-content: space-between; display:flex;">
        <div class="d-flex align-items-center" style="justify-content: flex-end; height:50px; border-radius:5px;">
            <div style="font-weight: bold; font-size: large;">
            </div>
        </div>
        <div class="d-flex align-items-center" style="justify-content: flex-end; height:50px; width:220px; border-radius:5px; background-color: #2F3439;">
            <div style="font-weight: bold; font-size: large; margin-right:10px; color:#FFF;">
            Rp{{number_format($TotalPerBarang,0,',' , '.')}},-
            </div>
        </div>
    </div>
    <div id="template" class="mt-3 ml-0" style="justify-content: space-between; display:flex;">
        <div class="row">
            <div class="col-7">
                <div class="col-12">
                    <div class="card card-primary card-outline">
                        <div class="row" style="padding: 20px 10px 10px 10px;">
                            <div class="form-group col-6">
                                <label class="formLabel">Kode Voucher</label>
                                <form id="voucherForm">
                                    <input id="idKodeVoucherSales" autocomplete="off" class="form-control formInput vHz" name="kodeVoucher" hz="#selectFindAndCheckId" tz="/transaction-sales/findAndCheck">
                                    <select hidden id="selectFindAndCheckId"></select>
                                    <input hidden id="idInput4RpVoucherCheck" class="form-control formInput">
                                </form>
                            </div>
                            <div class="form-group col-6">
                                <label class="formLabel">Saldo Voucher</label>
                                <input id="idInput4RpVoucher" type="text" class="form-control formInput classRp" readonly>
                            </div>
                            <div class="form-group col-12" style="margin-top: -10px;">
                                <label class="formLabel">Rp Voucher</label>
                                <input name="rpVoucher" oninput="FollowThisValueVoucher(this.value)" onkeydown="RunCheckAndReturnLater(event)" type="text" class="form-control formInput classRp" readonly id="idRpVoucherSales">
                            </div>
                            <div class="form-group col-12" style="margin-top: -10px;">
                                <label class="formLabel">Cash</label>
                                <input name="cashNominal" oninput="FollowThisValueCash(this.value)" type="text" class="form-control formInput classRp" id="idCashSales">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-5">
                <div class="col-12">
                    <div class="card card-primary card-outline">
                      <div class="card-bodyx">
                        <table border="0" width="100%" class="table table-borderless table-hover">
                            <tr>
                                <th>Total + Diskon</th>
                                <td>
                                    <input type="text" value="{{number_format($TotalPerBarang,0,',' , '.')}}" id="IdTotalSetelahDiskon" class="form-control formInput" readonly>
                                </td>
                            </tr>
                            <tr>
                                <th>Kembalian</th>
                                <td>
                                    <input type="text" value=0 id="IdKembalian" class="form-control formInput" readonly>
                                </td>
                            </tr>
                        </table>
                      </div>
                    </div>
                    <div style="justify-content: flex-end; display:flex; align-items:flex-end;">
                        <button type="button" class="btn btn-primary" onclick="RunThisStuffTuRunPayment()" title="Pay" data-dz-remove style="height: 40px; font-weight: bold;">
                            Bayar
                        </button>
                    </div>
                    <div hidden>
                        <form action="/transaction-sales/payment" class="windowForm postClassPayment" id="CreateFormX" dataTableId="#IDTableSalesProduct" method="post">
                        @csrf
                            <input name="idVoucher" id="idVoucher4Form">
                            <input name="kodeVoucher" id="kodeVoucher4Form">
                            <input name="rpVoucher" value=0 id="rpVoucher4Form">
                            <input name="rpCash" value=0 id="rpCash4Form">
                            <input name="kembalian" value=0 id="kembalian4Form">
                            <button type="submit" id="IdButtonSubmitThatIHidden"></button>
                        </form>
                    </div>
                    <div hidden>
                        <form action="/transaction-sales/cetakStruk" target="_blank" method="GET" id="cetakStrukForm">
                            @csrf
                            <button class="btn" id="CetakStrukId">ButtonCetak Struk</button>
                        </form>
                    </div>
                  </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).on("submit", "#voucherForm", function(e) {
        e.preventDefault();
        var me = $("#idKodeVoucherSales"),
            hz = me.attr('hz'),
            value = me.val(),
            name = me.attr('name'),
            tz = me.attr('tz');

        $.getJSON(tz + "?" + name + "=" + value, function(response) {
            e.preventDefault();
            // Update select options
            $(hz).html(response.options);
            var formattedValue = Number(response.inputValue).toLocaleString('id-ID') == 0 ? '' : Number(response.inputValue).toLocaleString('id-ID');
            $('#idInput4RpVoucher').val(formattedValue);
            $('#idInput4RpVoucherCheck').val(response.inputValue);
            $('#idVoucher4Form').val(response.inputId)
            $('#kodeVoucher4Form').val(response.inputKode)

            // Tambahkan logika setelah update
            setTimeout(() => {
                e.preventDefault();
                let checkValue = $('#selectFindAndCheckId').val();
                if (checkValue == '' || checkValue == null) {
                    e.preventDefault();
                    $('#idKodeVoucherSales').prop('readonly', false);
                    $('#idRpVoucherSales').prop('readonly', true);
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: 'Voucher Tidak Ditemukan',
                        confirmButtonColor: '#087D02',
                        confirmButtonText: 'OK'
                    });
                } else {
                    e.preventDefault();
                    $('#idKodeVoucherSales').prop('readonly', true);
                    $('#idRpVoucherSales').prop('readonly', false);
                    Swal.fire({
                        confirmButtonColor: "#087D02",
                        title: "Success!",
                        html: "Voucher Berhasil Ditambahkan!<br/>Silahkan Masukan Nominal Voucher Yang Ingin Dipakai",
                        icon: "success",
                        // timer: 1000
                    });
                }
            }, 1000);
        });
    });

    $(document).on("keydown", "#idKodeVoucherSales", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            $("#voucherForm").submit();
        }
    });
</script>
<script>
    function RunCheckAndReturnLater(e){
        if(e.key === "Enter" || e.keyCode === 13){
            e.preventDefault(); // Mencegah form submit atau tindakan default lainnya

            let saldo = parseInt(document.getElementById('idInput4RpVoucherCheck').value, 10); // jika value doank hasilnya sting, so butuh parseint untuk konversi, dan 10 as decimal
            let nominalVoucher = parseInt(document.getElementById('idRpVoucherSales').value.replace(/\./g, ''), 10);
            let priceBeforeDiscount = parseInt(document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, ''), 10)
            let variableX = (priceBeforeDiscount - nominalVoucher) < 0 ? 0 : priceBeforeDiscount - nominalVoucher;
            let priceAfterDuscount = Number(variableX).toLocaleString('id-ID')

            if (isNaN(nominalVoucher)) {
                e.preventDefault();
                Swal.fire({
                    icon: "warning",
                    title: "Oops...",
                    text: 'Harap Isi Nominal Voucher!',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
                return;
            }else if (nominalVoucher > saldo){
                e.preventDefault();
                Swal.fire({
                    icon: "warning",
                    title: "Oops...",
                    text: 'Nilai Melebihi Saldo Voucher!!!',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
            }else if (nominalVoucher < saldo){
                e.preventDefault();
                Swal.fire({
                    icon: "warning",
                    title: "Perhatian",
                    html: "Nilai voucher lebih kecil dari saldo<br/>Sisa saldo hangus karena voucher hanya dapat digunakan sekali. Lanjut?",
                    showCancelButton: true,
                    confirmButtonColor: '#087D02',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        e.preventDefault();
                        document.getElementById('IdTotalSetelahDiskon').value = priceAfterDuscount;
                        $('#idRpVoucherSales').prop('readonly', true);
                        RunCheckUdahNolBelum();
                        setTimeout(() => {
                            Swal.fire({
                                confirmButtonColor: "#087D02",
                                title: "Success!",
                                text: "Anda Berhasil Mendapat Potongan Harga!",
                                icon: "success",
                                // timer: 1000
                            });
                        }, 1000);
                    }
                });
            }else{
                e.preventDefault();
                document.getElementById('IdTotalSetelahDiskon').value = priceAfterDuscount;
                $('#idRpVoucherSales').prop('readonly', true);
                RunCheckUdahNolBelum();
                setTimeout(() => {
                    Swal.fire({
                        confirmButtonColor: "#087D02",
                        title: "Success!",
                        text: "Anda Berhasil Mendapat Potongan Harga!",
                        icon: "success",
                        // timer: 1000
                    });
                }, 1000);
            }
        }
    }
    function RunCheckUdahNolBelum(){
        event.preventDefault();
        let valueThatShouldYouCheck = parseInt(document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, ''), 10);
        if (valueThatShouldYouCheck == 0){
            $('#idCashSales').prop('readonly', true);
        }else{
            $('#idCashSales').prop('readonly', false);
        }
    }

    function RunThisStuffTuRunPayment(){
        event.preventDefault();
        let TotalAfterDiskon = parseInt(document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, ''), 10);
        let TotalCash = isNaN(parseInt(document.getElementById('idCashSales').value.replace(/\./g, ''), 10)) ? 0 : parseInt(document.getElementById('idCashSales').value.replace(/\./g, ''), 10);
        if(TotalCash < TotalAfterDiskon){
            Swal.fire({
                icon: "warning",
                title: "Oops...",
                text: 'Nominal Yang Anda Masukan Kurang Dari Total Belanja!',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if(TotalAfterDiskon == 0){
            Swal.fire({
                    icon: "question",
                    text: "Kamu Yakin Ingin Melanjutkan Transaksi Ini?",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#087D02',
                    showCancelButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#IdButtonSubmitThatIHidden').click();
                    }
                });
        }else{
            Swal.fire({
                    icon: "question",
                    text: "Kamu Yakin Ingin Melanjutkan Transaksi Ini?",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#087D02',
                    showCancelButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#IdButtonSubmitThatIHidden').click();
                    }
                });
        }
    }

    $(document).on("keydown", "#idCashSales", function(e){
        if(e.key == "Enter" || e.keyCode == 13){
            e.preventDefault();
            let TotalAfterDiskon = parseInt(document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, ''), 10);
            let TotalCash =  isNaN(parseInt(document.getElementById('idCashSales').value.replace(/\./g, ''), 10)) ? 0 : parseInt(document.getElementById('idCashSales').value.replace(/\./g, ''), 10);
            if(TotalCash < TotalAfterDiskon){
                Swal.fire({
                    icon: "warning",
                    title: "Oops...",
                    text: 'Nominal Yang Anda Masukan Kurang Dari Total Belanja!',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
            }else if(TotalAfterDiskon == 0){
                Swal.fire({
                    icon: "question",
                    text: "Kamu Yakin Ingin Melanjutkan Transaksi Ini?",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#087D02',
                    showCancelButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#IdButtonSubmitThatIHidden').click();
                    }
                });

            }else{
                Swal.fire({
                    icon: "question",
                    text: "Kamu Yakin Ingin Melanjutkan Transaksi Ini?",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#087D02',
                    showCancelButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#IdButtonSubmitThatIHidden').click();
                    }
                });

            }
        }
    });

    function FollowThisValueVoucher(x){
        event.preventDefault();
        let a = parseInt(x.replace(/\./g, ''), 10)
        document.getElementById('rpVoucher4Form').value = a;
    }

    // function FollowThisValueCash(y){
    //     event.preventDefault();
    //     let b = parseInt(y.replace(/\./g, ''), 10)
    //     let TotalAfterDiskon = parseInt(document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, ''), 10);
    //     let kembalian = b - TotalAfterDiskon;
    //     let kembalianRupiah = Number(kembalian).toLocaleString('id-ID') != 0 ? Number(kembalian).toLocaleString('id-ID') : 0;
    //     document.getElementById('rpCash4Form').value = b;
    //     document.getElementById('IdKembalian').value = kembalianRupiah
    //     document.getElementById('kembalian4Form').value = Number(kembalian).toLocaleString('id-ID') != 0 ? kembalian : 0
    // }

    function FollowThisValueCash(y){
        event.preventDefault();

        // Convert input to number, or use 0 if empty
        let b = y.replace(/\./g, '') === '' ? 0 : parseInt(y.replace(/\./g, ''), 10);
        let TotalAfterDiskon = document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, '') === '' ? 0 : parseInt(document.getElementById('IdTotalSetelahDiskon').value.replace(/\./g, ''), 10);

        // Calculate kembalian
        let kembalian = b - TotalAfterDiskon;

        // Format kembalian for display
        let kembalianRupiah = kembalian !== 0 ? Number(kembalian).toLocaleString('id-ID') : '0';

        // Set values in the form
        document.getElementById('rpCash4Form').value = b;
        document.getElementById('IdKembalian').value = kembalianRupiah;
        document.getElementById('kembalian4Form').value = kembalian !== 0 ? kembalian : 0;
    }


    $(document).on("submit", ".postClassPayment", function (event) {
        event.preventDefault();
        var me = $(this);
        let href = me.attr("action");
        var form = $(".postClassPayment");
        let formData = me.serialize();
        let table = $("#tableResult").attr("action");
        var windowId = me.closest('.windowContainer').first().attr('windowId');
        var tableAttr = me.attr('dataTableId');
        var tableId = $(tableAttr);
        var dataTable = $("#table").DataTable();
        form.find(".help-block").remove();
        form.find(".form-floating").removeClass("has-error");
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
                    text: "Transaksi Berhasil!",
                    icon: "success",
                    timer : 1000
                });
                document.getElementById('CetakStrukId').click();
                document.getElementById('IdButtonSearchIknow').click();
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
            complete :  function(){
                ReloadDataOfShit();
            }
        });
    });
</script>


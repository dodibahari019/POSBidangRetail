$(document).ready(function(){
    $(document).on("keyup", ".classRp", function () {
        var v = $(this).val();
        var q = formatRupiah(v);
        $(this).val(q);
    });
    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ?  rupiah : '');
    }

    $(document).on("submit", "#DestroyOfFormId", function (event) {
        event.preventDefault();
        let me = $(this);
        let href = me.attr("action");
        let formData = $("#DestroyOfFormId").serialize();
        let table = $("#tableResult").attr("action");
        // var tableAttr = me.parent().attr('tableId');
        var tableAttr = me.closest('table').attr('id');
        var tableId = $("#"+tableAttr+"");
        Swal.fire({
            title: 'Kamu Yakin?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#087D02',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: href,
                    data: formData,
                    success: function (result) {
                        tableId.DataTable().ajax.reload(null, false);
                        tableId.DataTable().draw(false);
                        Swal.fire({
                            confirmButtonColor: "#087D02",
                            title: "Success!",
                            text: "Data Telah Dihapus",
                            icon: "success",
                            timer:1000
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Penghapusan Gagal",
                        });
                    },
                });
            }
        });
    });

    $(document).on("submit", "#DestroyOfFormIdSales", function (event) {
        event.preventDefault();
        let me = $(this);
        let href = me.attr("action");
        let formData = $("#DestroyOfFormIdSales").serialize();
        let table = $("#tableResult").attr("action");
        // var tableAttr = me.parent().attr('tableId');
        var tableAttr = me.closest('table').attr('id');
        var tableId = $("#"+tableAttr+"");
        Swal.fire({
            title: 'Kamu Yakin?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#087D02',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "post",
                    url: href,
                    data: formData,
                    success: function (result) {
                        tableId.DataTable().ajax.reload(null, false);
                        tableId.DataTable().draw(false);
                        ReloadDataOfShit();
                        Swal.fire({
                            confirmButtonColor: "#087D02",
                            title: "Success!",
                            text: "Data Telah Dihapus",
                            icon: "success",
                            timer:1000
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Penghapusan Gagal",
                        });
                    },
                });
            }
        });
    });

    $(document).on("submit", "#CreateForm", function (event) {
        event.preventDefault();
        var me = $(this);
        let href = me.attr("action");
        var form = $("#CreateForm");
        let formData = form.serialize();
        let tableAttr = me.attr('dataTableId');
        var tableId = $(tableAttr).DataTable(); // Mengakses instance DataTable yang benar
        var windowId = me.closest('.windowContainer').first().attr('windowId');

        // Reset error messages
        form.find(".help-block").remove();
        form.find(".form-floating").removeClass("has-error");

        $.ajax({
            type: "post",
            url: href,
            data: formData,
            success: function (result) {
                tableId.ajax.reload(null, false); // Reload dataTable
                $('#' + windowId).PopupWindow('close');
                Swal.fire({
                    confirmButtonColor: "#087D02",
                    title: "Success!",
                    text: "Data Berhasil Disimpan",
                    icon: "success",
                    timer: 1000
                });
            },
            error: function (xhr) {
                var res = xhr.responseJSON;
                if ($.isEmptyObject(res) == false) {
                    $.each(res.errors, function (key, value) {
                        $("#" + key)
                            .closest(".form-group")
                            .addClass("has-error")
                            .append(
                                '<span class="help-block" style="color: #DC3545;">' +
                                    value +
                                "</span>"
                            );
                    });
                }
            },
        });
    });

    $(document).on("submit", ".postClass", function (event) {
        event.preventDefault();
        var me = $(this);
        let href = me.attr("action");
        var form = $(".postClass");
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
                    text: "Data Berhasil Disimpan",
                    icon: "success",
                    timer : 1000
                });
                // document.getElementById('subViewData').click();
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
        });
    });

    $(document).on("submit", "#editForm", function (event) {
        event.preventDefault();
        var me = $(this);
        let href = me.attr("action");
        let formData = $("#editForm").serialize();
        // let table = $("#tableResult").attr("action");
        // var tableAttr = me.parent().attr('tableId');
        // var tableId = $(tableAttr);
        var tableAttr = me.attr('dataTableId');
        // alert(tableAttr);
        var tableId = $(tableAttr);
        var windowId = me.closest('.windowContainer').first().attr('windowId');
        var form = $("#editForm");
        // alert(windowId);
        form.find(".help-block").remove();
        form.find(".form-group").removeClass("has-error");
        $.ajax({
            type: "post",
            url: href,
            data: formData,
            success: function (result) {
                tableId.DataTable().draw(false);
                $('#'+windowId+"").PopupWindow('close');
                // $("#formModal").modal("hide");

                tableId.DataTable().ajax.reload(null, false);
                Swal.fire({
                    confirmButtonColor: "rgba(10, 161, 48, 0.986)",
                    title: "Success!",
                    text: "Data Has Been Edited",
                    icon: "success",
                    timer:1000
                });
            },
            error: function (xhr) {
                var res = xhr.responseJSON;
                if ($.isEmptyObject(res) == false) {
                    $.each(res.errors, function (key, value) {
                        $("#" + key)
                            .closest(".form-group")
                            .addClass("has-error")
                            .append(
                                '<span class="help-block" style="color: red;">' +
                                    value +
                                    "</span>"
                            );
                    });
                }
            },
        });
    });




























})

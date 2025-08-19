<form action="/master-voucher/store" class="windowForm postClass" id="CreateFormX" dataTableId="#tableVoucher" method="post">
    @csrf
    <div class="card-body">
      <div class="row">
        <div class="form-group col-12">
          <label class="formLabel">Kode Voucher</label>
          <input autocomplete="off" name="kodeVoucher" onkeydown="EnterThisForm(event)" type="text" class="form-control formInput" id="id4kodeVoucher">
        </div>
        <div class="form-group col-12">
          <label class="formLabel">Rp Voucher</label>
          <input autocomplete="off" name="rpVoucher" onkeydown="EnterThisForm(event)" type="text" class="form-control formInput classRp" id="id4rpVoucher">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButtonVoucher" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisForm()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
<button hidden onclick="RunClear()" id="IDTombol">clear</button>
<script>
    function EnterThisForm(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisForm();
        }
    }

    function RunThisForm(){
        let kodeVoucher = document.getElementById('id4kodeVoucher').value;
        let x = document.getElementById('id4rpVoucher').value;
        let numericString = x.replace(/Rp\s|[^0-9]/g, '');
        let rpVoucher = parseInt(numericString, 10);
        console.log(rpVoucher);

        if(kodeVoucher == '' || kodeVoucher == null){
            Swal.fire({
                text: 'Please Fill The Kode Voucher Field!',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            })
        }else if(rpVoucher == '' || rpVoucher == null){
            Swal.fire({
                text: 'Please Fill The Rp Voucher Field!',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            })
        }else if (!/^\d+$/.test(rpVoucher)) {
                Swal.fire({
                    text: 'Rp Voucher must be a number!',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
        }else{
            $('#ID4SubmitButtonVoucher').click();
        }
    }
</script>

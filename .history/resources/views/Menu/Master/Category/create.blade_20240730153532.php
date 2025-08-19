<form action="/master-category/store" class="windowForm postClass" id="CreateFormX" dataTableId="#tableCategory" method="post">
    @csrf
    <div class="card-body">
      <div class="row">
        <div class="form-group col-12">
          <label class="formLabel">Nama Category</label>
          <input name="namaCategory" autocomplete="off" onkeydown="EnterThisFormCategory(event)" type="text" class="form-control formInput" id="id4NamaCategory">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButtonCategory" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisFormCategory()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
<button hidden onclick="RunClear()" id="IDTombol">clear</button>
<script>
    function EnterThisFormCategory(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisFormCategory();
        }
    }

    function RunThisFormCategory(){
        let kodeVoucher = document.getElementById('id4NamaCategory').value;

        if(kodeVoucher == '' || kodeVoucher == null){
            Swal.fire({
                text: 'Please Fill The Kode Voucher Field!',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            })
        }else{
            $('#ID4SubmitButtonCategory').click();
        }
    }
</script>

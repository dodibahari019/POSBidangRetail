<form action="/master-uom/store" class="windowForm postClass" id="CreateFormX" dataTableId="#tableUOM" method="post">
    @csrf
    <div class="card-body">
      <div class="row">
        <div class="form-group col-12">
          <label class="formLabel">Nama Kemasan</label>
          <input name="namaKemasan" autocomplete="off" onkeydown="EnterThisForm(event)" type="text" class="form-control formInput" id="id4NamaKemasan">
        </div>
        <div class="form-group col-12">
          <label class="formLabel">Singkatan Kemasan</label>
          <input name="singkatanKemasan" autocomplete="off" onkeydown="EnterThisForm(event)" type="text" class="form-control formInput" id="id4singkatanKemasan">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButtonKemasan" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisFormKemasan()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
<script>
    function EnterThisForm(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisFormKemasan();
        }
    }

    function RunThisFormKemasan(){
        let kodeVoucher = document.getElementById('id4NamaKemasan').value;
        let rpVoucher = document.getElementById('id4singkatanKemasan').value;

        if(kodeVoucher == '' || kodeVoucher == null){
            Swal.fire({
                text: 'Please Fill The Nama Kemasan Field!',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            })
        }else if(rpVoucher == '' || rpVoucher == null){
            Swal.fire({
                text: 'Please Fill The Singkatan Kemasan Field!',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            })
        }else{
            $('#ID4SubmitButtonKemasan').click();
        }
    }
</script>

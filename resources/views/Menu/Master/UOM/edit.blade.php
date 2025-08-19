@foreach ($data as $x)
<form action="/master-uom/update/{{ $x->idKemasan }}" class="windowForm postClassX" id="editForm" dataTableId="#tableUOM" method="post">
    @csrf
    @method('put')
    <div class="card-body">
      <div class="row">
        <div class="form-group col-12">
          <label class="formLabel">Nama Kemasan</label>
          <input name="namaKemasan" autocomplete="off" onkeydown="EnterThisFormEditKemasan(event)" value="{{ $x->namaKemasan }}" type="text" class="form-control formInput" id="id4NamaKemasanEdit">
        </div>
        <div class="form-group col-12">
          <label class="formLabel">SingkatanKemasan</label>
          <input name="singkatanKemasan" autocomplete="off" onkeydown="EnterThisFormEditKemasan(event)" value="{{ $x->singkatanKemasan }}" type="text" class="form-control formInput" id="id4singkatanKemasanEdit">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButtonVoucherEdit" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisFormEdit()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
@endforeach
<button hidden onclick="RunClear()" id="IDTombol">clear</button>
<script>
    function EnterThisFormEditKemasan(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisFormEdit();
        }
    }

    function RunThisFormEdit(){
        let kodeVoucher = document.getElementById('id4NamaKemasanEdit').value;
        let rpVoucher = document.getElementById('id4singkatanKemasanEdit').value;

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
            $('#ID4SubmitButtonVoucherEdit').click();
        }
    }
</script>

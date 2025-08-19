@foreach ($data as $x)
<form action="/master-category/update/{{ $x->idKategori }}" class="windowForm postClassX" id="editForm" dataTableId="#tableCategory" method="post">
    @csrf
    @method('put')
    <div class="card-body">
      <div class="row">
        <div class="form-group col-12">
          <label class="formLabel">Nama Category</label>
          <input name="namaCategory" autocomplete="off" onkeydown="EnterThisFormEditCategory(event)" value="{{ $x->namaKategori }}" type="text" class="form-control formInput" id="id4namaKategoriEdit">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButtonVoucherEditCat" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisFormEditCategori()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
@endforeach
<button hidden onclick="RunClear()" id="IDTombol">clear</button>
<script>
    function EnterThisFormEditCategory(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisFormEditCategori();
        }
    }

    function RunThisFormEditCategori(){
        let kodeVoucher = document.getElementById('id4namaKategoriEdit').value;

        if(kodeVoucher == '' || kodeVoucher == null){
            Swal.fire({
                text: 'Please Fill The Kode Voucher Field!',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            })
        }else{
            $('#ID4SubmitButtonVoucherEditCat').click();
        }
    }
</script>

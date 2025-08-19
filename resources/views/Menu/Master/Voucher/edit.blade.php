@foreach ($data as $x)
<form action="/master-voucher/update/{{ $x->idVoucher }}" class="windowForm postClassX" id="editForm" dataTableId="#tableVoucher" method="post">
    @csrf
    @method('put')
    <div class="card-body">
      <div class="row">
        <div class="form-group col-12">
          <label class="formLabel">Kode Voucher</label>
          <input readonly name="kodeVoucher" onkeydown="EnterThisFormEdit(event)" value="{{ $x->kodeVoucher }}" type="text" class="form-control formInput" id="id4kodeVoucherEdit">
        </div>
        <div class="form-group col-12">
          <label class="formLabel">Rp Voucher</label>
          <input autocomplete="off" name="rpVoucher" onkeydown="EnterThisFormEdit(event)" value="{{number_format($x->rpVoucher,0,',' , '.')}}" type="text" class="form-control formInput classRp" id="id4rpVoucherEdit">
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
    function EnterThisFormEdit(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisFormEdit();
        }
    }

    function RunThisFormEdit(){
        let kodeVoucher = document.getElementById('id4kodeVoucherEdit').value;
        let x = document.getElementById('id4rpVoucherEdit').value;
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
        } else if (!/^\d+$/.test(rpVoucher)) {
                Swal.fire({
                    text: 'Rp Voucher must be a number!',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
        }else{
            $('#ID4SubmitButtonVoucherEdit').click();
        }
    }
</script>

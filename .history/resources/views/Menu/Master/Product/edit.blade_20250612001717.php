@foreach ($data as $x)
<form action="/master-product/update/{{ $x->idProduct }}" class="windowForm postClassX" id="editForm" dataTableId="#tableProduct" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')
    <div class="card-body">
        <div class="row">
            <div class="form-group col-6">
                <label class="formLabel">Barcode</label>
                <input readonly value="{{ $x->barcode }}" autocomplete="off" name="barcode" type="text" class="form-control formInput" id="id4barcode">
            </div>
            <div class="form-group col-6">
                <label class="formLabel">Produk</label>
                <input value="{{ $x->namaProduct }}" autocomplete="off" onkeydown="EnterThisFormProductEdit(event)" name="namaProduct" type="text" class="form-control formInput" id="id4product">
            </div>
        </div>
        <div class="row">
            <div class="form-group col-6">
                <label class="formLabel">Kategori</label>
                <select name="namaKategori" class="form-control formInput" id="id4kategori">
                    <option selected value="{{ $x->namakategori }}">{{ $x->namakategori }}</option>
                  @foreach ($dataKategori as $xv)
                    <option value='{{$xv->namakategori}}'>{{$xv->namakategori}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-6">
                <label class="formLabel">Kemasan</label>
                <select name="singkatanKemasan" class="form-control formInput" id="id4kemasan">
                    <option value="{{ $x->singkatanKemasan }}" selected>{{ $x->singkatanKemasan }}</option>
                  @foreach ($datauom as $xy)
                  <option value='{{$xy->singkatanKemasan}}'>{{$xy->singkatanKemasan}}</option>
                  @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-4">
                <label class="formLabel">Stok</label>
                <input value="{{number_format($x->stockAkhir,0,',' , '.')}}" autocomplete="off" onkeydown="EnterThisFormProductEdit(event)" name="stockAkhir" type="text" class="form-control formInput classRp" id="id4stockakhir">
            </div>
            <div class="form-group col-4">
                <label class="formLabel">Harga Beli</label>
                <input value="{{number_format($x->hargaBeli,0,',' , '.')}}" autocomplete="off" onkeydown="EnterThisFormProductEdit(event)" name="hargaBeli" type="text" class="form-control formInput classRp" id="id4hargabeli">
            </div>
            <div class="form-group col-4">
                <label class="formLabel">Harga Jual</label>
                <input value="{{number_format($x->hargaJual,0,',' , '.')}}" autocomplete="off" onkeydown="EnterThisFormProductEdit(event)" name="hargaJual" type="text" class="form-control formInput classRp" id="id4hargajual">
            </div>
        </div>
        {{-- <div class="row">
            <div class="col-12">
                <label class="formLabel">Gambar</label>
                <input value="{{ $x->barcode }}" autocomplete="off" onkeydown="EnterThisFormProductEdit(event)" name="images" type="file" class="form-control formInput" id="id4image">
            </div>
        </div> --}}
        <div class="row">
            <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
                <button hidden type="submit" id="ID4SubmitButtonEdit" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Simpan</button>
                <button type="button" onclick="RunThisFormProductEdit()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</form>
@endforeach
  <script>
    function EnterThisFormProductEdit(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisFormProductEdit();
        }
    }
    function RunThisFormProductEdit(){
        let namaProduct = document.getElementById('id4product').value;
        let barcode = document.getElementById('id4barcode').value;
        let kategori = document.getElementById('id4kategori').value;
        let singkatanKemasan = document.getElementById('id4kemasan').value;

        let x = document.getElementById('id4stockakhir').value;
        let numericString = x.replace(/Rp\s|[^0-9]/g, '');
        let stockakhir = parseInt(numericString, 10);

        let y = document.getElementById('id4hargabeli').value;
        let numericString1 = y.replace(/Rp\s|[^0-9]/g, '');
        let hargabeli = parseInt(numericString1, 10);

        let z = document.getElementById('id4hargajual').value;
        let numericString2 = z.replace(/Rp\s|[^0-9]/g, '');
        let hargajual = parseInt(numericString2, 10);

        if(namaProduct == '' || namaProduct == null){
            Swal.fire({
                text: 'Silakan isi kolom Produk',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if(barcode == '' || barcode == null){
            Swal.fire({
                text: 'Silakan isi kolom Barcode',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if(kategori == '' || kategori == null){
            Swal.fire({
                text: 'Silakan isi kolom Kategori',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if(singkatanKemasan == '' || singkatanKemasan == null){
            Swal.fire({
                text: 'Silakan isi kolom UOM',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if(stockakhir == '' || stockakhir == null){
            Swal.fire({
                text: 'Silakan isi kolom Stok Akhir',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if (!/^\d+$/.test(stockakhir)) {
                Swal.fire({
                    text: 'Stock must be a number!',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
        }else if(hargabeli == '' || hargabeli == null){
            Swal.fire({
                text: 'Silakan isi kolom Harga Beli',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if (!/^\d+$/.test(hargabeli)) {
                Swal.fire({
                    text: 'Harga Beli must be a number!',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
        }else if(hargajual == '' || hargajual == null){
            Swal.fire({
                text: 'Silakan isi kolom Harga Jual',
                icon: 'warning',
                confirmButtonColor: '#087D02',
                confirmButtonText: 'OK'
            });
        }else if (!/^\d+$/.test(hargajual)) {
                Swal.fire({
                    text: 'Harga Jual must be a number!',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                });
        }else{
            document.getElementById('ID4SubmitButtonEdit').click();
        }
    }
  </script>

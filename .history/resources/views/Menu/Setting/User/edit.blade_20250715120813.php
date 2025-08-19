@foreach($data as $dt)
<form action="/seting user/update/{{ $dt->userId }}" class="windowForm postClassX" id="editForm" dataTableId="#tableUser" method="post">
    @csrf
    @method('put')
    <div class="card-body">
      <div class="row">
        <div class="form-group col-6">
          <label class="formLabel">Username</label>
          <input readonly autocomplete="off" value="{{ $dt->username }}" name="userName" type="text" class="form-control formInput" id="id4userName">
        </div>
        <div class="form-group col-6">
          <label class="formLabel">Password</label>
          <input autocomplete="off" value="{{ $dt->password }}" name="password" type="password" class="form-control formInput" id="id4password">
        </div>
      </div>
      <div class="row">
        <div class="form-group col-6">
          <label class="formLabel">Full Name</label>
          <input autocomplete="off" value="{{ $dt->full_name }}" name="fullName" type="text" class="form-control formInput" id="id4fullname">
        </div>
        <div class="form-group col-6">
          <label class="formLabel">Email</label>
          <input autocomplete="off" value="{{ $dt->email }}" name="email" type="email" class="form-control formInput" id="id4email">
        </div>
      </div>
      <div class="row">
        <div class="form-group col-6">
          <label class="formLabel">No. Hp</label>
          <input autocomplete="off" value="{{ $dt->phone_number }}" name="phoneNumber" type="text" class="form-control formInput" id="id4phonenumber">
        </div>
        <div class="form-group col-6">
          <label class="formLabel">Status</label>
          <select name="status" class="form-control formInput" id="id4isActive">
            <option selected value="{{ $dt->isActive }}">{{ $dt->isActive == 1 ? "Active" : "Inactive"}}</option>
            <option value={{ $dt->isActive == 1 ? 0 : 1}}>{{ $dt->isActive == 1 ? "Inactive" : "Active"}}</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="form-group col-12">
            <label class="formLabel">Jabatan</label>
            <select name="jabatan" id="id4jabatan" class="form-control formInput" id="id4isActive">
                    <option selected value="{{ $dt->idTipeUser }}">{{ $dt->isActive == 1 ? "Active" : "Inactive"}}</option>                @foreach ($listOfTipeUser as $y)
                    <option value="{{ $y->idTipeUser }}">{{ $y->TipeUser }}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <label class="formLabel">Address</label>
          <input autocomplete="off" value="{{ $dt->address }}" name="address" type="text" class="form-control formInput" id="id4address">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButtonEdit" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisForm()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
@endforeach
<script>
    function EnterThisForm(event){
        document.getElementById('ID4SubmitButtonEdit').click();
    }

    function RunThisForm(){
        let userName = document.getElementById('id4userName').value;
        let password = document.getElementById('id4password').value;
        let fullname = document.getElementById('id4fullname').value;
        let email = document.getElementById('id4email').value;
        let phonenumber = document.getElementById('id4phonenumber').value;
        let address = document.getElementById('id4address').value;

        // if(event.key == "Enter" || event.keyCode == 13){
            if(userName == '' || userName == null){
                Swal.fire({
                    text: 'Please Fill The UserName Field?',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else if(password == '' || password == null){
                Swal.fire({
                    text: 'Please Fill The Password Field?',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else if(fullname == '' || fullname == null){
                Swal.fire({
                    text: 'Please Fill The Full Name Field?',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else if(email == '' || email == null){
                Swal.fire({
                    text: 'Please Fill The Email Field?',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else if(phonenumber == '' || phonenumber == null){
                Swal.fire({
                    text: 'Please Fill The Phone Number Field?',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else if(address == '' || address == null){
                Swal.fire({
                    text: 'Please Fill The Address Field?',
                    icon: 'warning',
                    confirmButtonColor: '#087D02',
                    confirmButtonText: 'OK'
                })
            }else{
                $('#ID4SubmitButtonEdit').click();
            }
        // }
    }
</script>

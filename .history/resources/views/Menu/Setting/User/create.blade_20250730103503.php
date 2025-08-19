<form action="/seting user/store" class="windowForm postClass" id="CreateFormX" dataTableId="#tableUser" method="post">
    @csrf
    <div class="card-body">
      <div class="row">
        <div class="form-group col-6">
          <label class="formLabel">Username</label>
          <input onkeydown="EnterThisForm(event)" name="userName" autocomplete="off" type="text" class="form-control formInput" id="id4userName">
        </div>
        <div class="form-group col-6">
          <label class="formLabel">Password</label>
          <input onkeydown="EnterThisForm(event)" name="password" autocomplete="off" type="password" class="form-control formInput" id="id4password">
        </div>
      </div>
      <div class="row">
        <div class="form-group col-6">
          <label class="formLabel">Nama Lengkap</label>
          <input onkeydown="EnterThisForm(event)" name="fullName" autocomplete="off" type="text" class="form-control formInput" id="id4fullname">
        </div>
        <div class="form-group col-6">
          <label class="formLabel">Email</label>
          <input onkeydown="EnterThisForm(event)" name="email" autocomplete="off" type="email" class="form-control formInput" id="id4email">
        </div>
      </div>
      <div class="row">
        <div class="form-group col-6">
          <label class="formLabel">No. Hp</label>
          <input onkeydown="EnterThisForm(event)" name="phoneNumber" autocomplete="off" type="text" class="form-control formInput" id="id4phonenumber">
        </div>
        <div class="form-group col-6">
          <label class="formLabel">Status</label>
          <select onkeydown="EnterThisForm(event)"  name="status" class="form-control formInput" id="id4isActive">
            <option value=1>Active</option>
            <option value=0>Non-Active</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="form-group col-12">
            <label class="formLabel">Jabatan</label>
            <select onkeydown="EnterThisForm(event)"  name="jabatan" id="id4jabatan" class="form-control formInput" id="id4isActive">
                <option selected></option>
                @foreach ($listOfTipeUser as $y)
                    <option value="{{ $y->idTipeUser }}">{{ $y->TipeUser }}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <label class="formLabel">Alamat</label>
          <input onkeydown="EnterThisForm(event)"  name="address" autocomplete="off" type="text" class="form-control formInput" id="id4address">
        </div>
      </div>
      <div class="row">
          <div class="col-12 mt-3" style="justify-content:flex-end; display:flex;">
            <button hidden type="submit" id="ID4SubmitButton" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
            <button type="button" onclick="RunThisForm()" style="width:120px; text-align:center; font-weight:600;" class="btn btn-primary">Save</button>
          </div>
      </div>
    </div>
</form>
<button hidden onclick="RunClear()" id="IDTombol">clear</button>
<script>
    // $(document).ready(function(){
    //     setTimeout(() => {
    //         document.getElementById('IDTombol').click();
    //     }, 1000);
    // })

     function RunClear(){
        document.getElementById('id4userName').value = '';
        document.getElementById('id4password').value = '';
        document.getElementById('id4fullname').value = '';
        document.getElementById('id4email').value = '';
        document.getElementById('id4phonenumber').value = '';
        document.getElementById('id4address').value = '';
        document.getElementById('id4isActive').value = '1';
        // document.getElementById('id4isActive').disabled = true;
    }

    function EnterThisForm(event){
        if(event.key == "Enter" || event.keyCode == 13){
            event.preventDefault();
            RunThisForm();
        }
    }

    function RunThisForm(){
        let userName = document.getElementById('id4userName').value;
        let password = document.getElementById('id4password').value;
        let fullname = document.getElementById('id4fullname').value;
        let email = document.getElementById('id4email').value;
        let jabatan = document.getElementById('id4jabatan').value;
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
            }else if(jabatan == '' || jabatan == null){
                Swal.fire({
                    text: 'Please Fill The Jabatan Field?',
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
                $('#ID4SubmitButton').click();
            }
        // }
    }
</script>

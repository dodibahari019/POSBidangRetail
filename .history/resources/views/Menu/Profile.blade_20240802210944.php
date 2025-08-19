@extends('Component.Frame')
{{--
PEMBAGIAN TUGAS :
LOGIN - REGISTER - MIDDLEWARE - REPORT CENTER : GINTARA SAPUTRA (10123312)
DATABASE - DASHBOARD - SETTING USER - MASTER VOUCHER - SALES : DODI BAHARI (10123316)
PROFILE - MASTER KEMASAN - MASTER CATEGORY - LAPORAN : BARARTA HAMZA (10123343)
--}}
@section('Title')
PROFILE
@endsection
@section('TitleOfHeader')
PROFILE
@endsection
@section('Css')
<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden;
    }

    #tabView-content-body, .container-fluid, .row, .card {
        height: calc(100% - 120px); /*enough*/
    }

    .card-body {
        height: calc(100vh - 40px);
        overflow-y: auto;
        /* scrollbar-width: thin; Firefox */
        scrollbar-width: none;
        scrollbar-color: transparent transparent; /* Firefox */
    }

    .card-body::-webkit-scrollbar {
        width: 0px; /* Safari and Chrome */
        scrollbar-width: none;
        background: transparent; /* Safari and Chrome */
        display: none;
    }

    .card-body::-webkit-scrollbar-thumb {
        background: transparent; /* Safari and Chrome */
        border-radius: 0px; /* Safari and Chrome */
    }
</style>
@endsection
@section('BodySection')
    <div class="container-fluid">
        <div class="row">
            <!-- Profile Section -->
            <div class="col-md-4">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            <img class="profile-user-img img-fluid img-circle" src="image/iconUser.png" alt="User profile picture">
                        </div>
                        <h3 class="profile-username text-center">{{$username}}</h3>
                        <p class="text-muted text-center">Kasir / Kepala Toko</p>
                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>IG Author</b> <a class="float-right" target="_blank" href="https://www.instagram.com/gintarasptra/?hl=en"><b>@gintarasptra</b></a>
                            </li>
                            <li class="list-group-item">
                                <b>IG Author</b> <a class="float-right" target="_blank" href="https://www.instagram.com/dody_bahary019?igsh=MWNobjRzcjA3enpkeA=="><b>@dody_bahary019</b></a>
                            </li>
                            <li class="list-group-item">
                                <b>IG Author</b> <a class="float-right" target="_blank" href="https://www.instagram.com/barrtahmza?igsh=MXUxMGgwMGh6Zm9qeA=="><b>@barrtahmza</b></a>
                            </li>
                        </ul>
                        <a href="#" class="btn btn-primary btn-block"><b>Thanks</b></a>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="col-md-8">
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <div class="tab-content">
                            <!-- Settings Tab -->
                            <div class="active tab-pane" id="settings">
                                <form class="form-horizontal">
                                    <div class="form-group row">
                                        <label for="inputUsername" class="col-sm-2 col-form-label">Username</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="inputUsername" value="{{$username}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" id="inputEmail" value="{{ $email }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputFullName" class="col-sm-2 col-form-label">Full Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="inputFullName" value="{{ $full_name }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputAddress" class="col-sm-2 col-form-label">Address</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" id="inputAddress" value="{{ $address }}" readonly />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputPhoneNumber" class="col-sm-2 col-form-label">No. Hp</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="inputPhoneNumber" value="{{ $phone_number }}" readonly>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span style="font-weight: bold; margin-left: 15px;">SHADOWBITES</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="image/iconUser.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="/profile" class="d-block" style="font-weight: bold;">{{ $username }}</a>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @if($tipeUser == "Administrator"){
                <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-wrench"></i>
                    <p>
                        Setting
                        <i class="right fas fa-angle-left"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="/setting-user" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>User</p>
                        </a>
                    </li>
                    </ul>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-recycle"></i>
                    <p>
                      Master
                      <i class="right fas fa-angle-left"></i>
                    </p>
                  </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="/master-uom" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Unit Of Measure</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="/master-category" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Category</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="/master-product" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Product</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="/master-voucher" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Voucher</p>
                      </a>
                    </li>
                  </ul>
                </li>
            }@elseif($tipeUser == 'Kasir'){
                <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-cart-plus"></i>
                    <p>
                        Transaction
                        <i class="right fas fa-angle-left"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="/transaction-sales" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Sales</p>
                        </a>
                    </li>
                    </ul>
                </li>
            }
            @elseif($tipeUser == 'Owner'){
                <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-chart-pie"></i>
                    <p>
                        Report Center
                        <i class="right fas fa-angle-left"></i>
                    </p>
                    </a>
                    <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="/report-center" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Report File</p>
                        </a>
                    </li>
                    </ul>
                </li>
            }
            @endif
          {{-- <li class="nav-item">
            <a href="#" class="nav-link">
              <i style="color: red; font-weight: bold;" class="nav-icon fas fa-sign-out-alt"></i>
              <p style="font-weight: bold;">
                Log Out
              </p>
            </a>
          </li> --}}
          <li class="nav-item">
            <form action="/logout" method="POST">
              @csrf
                <button class="custom-button nav-link" style="justify-content: flex-start; display:flex;" type="submit">
                    <i style="color: red; font-weight: bold; margin-left:10px;" class="nav-icon fas fa-sign-out-alt"></i>
                    <p style="font-weight: bold;">Log Out
                    </p>
                </button>
          </form>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
<style>
    .custom-button {
        width: 150px;
        background-color: #363C43;
        color: white;
        border: none;
        padding: 10px;
        cursor: pointer;
        box-shadow: none;
        outline: none;
        }
 </style>

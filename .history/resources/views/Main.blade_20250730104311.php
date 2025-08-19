@extends('Component.Frame')
{{--
PEMBAGIAN TUGAS :
LOGIN - REGISTER - MIDDLEWARE - REPORT CENTER : GINTARA SAPUTRA (10123312)
DATABASE - DASHBOARD - SETTING USER - MASTER VOUCHER - SALES : DODI BAHARI (10123316)
PROFILE - MASTER KEMASAN - MASTER CATEGORY - LAPORAN : BARARTA HAMZA (10123343)
--}}
@section('Title')
DASHBOARD
@endsection
@section('TitleOfHeader')
DASHBOARD
@endsection
@section('BodySection')
<div class="row">
    <!-- ./col -->
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-warning">
        <div class="inner">
          <h3 id="idTotalUser">{{ $RecentlyOfTotalUserTerdaftar }}</h3>

          <p>Pengguna Terdaftar</p>
        </div>
        <div class="icon">
          <i class="ion ion-person-add"></i>
        </div>
        <a href="/report-center" class="small-box-footer">Informasi Lengkap <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-success">
        <div class="inner">
          <h3 id="idTotalProduct">{{ $RecentlyOfTotalProduct }}</h3>

          <p>Produk</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
        <a href="/report-center" class="small-box-footer">Informasi Lengkap <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-info">
        <div class="inner">
          <h3 id="idTotalSales">{{ $RecentlyOfTotalSales }}</h3>

          <p>Sales</p>
        </div>
        <div class="icon">
          <i class="ion ion-bag"></i>
        </div>
        <a href="/report-center" class="small-box-footer">
          Informasi Lengkap <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-danger">
        <div class="inner">
          <h3 id="idTotalReport">{{ $RecentlyOfTotalReport }}</h3>

          <p>Voucher Aktif</p>
        </div>
        <div class="icon">
          <i class="ion ion-pie-graph"></i>
        </div>
        <a href="/report-center" class="small-box-footer">Informasi Lengkap <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <!-- ./col -->
  </div>
  <!-- /.row -->

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title" style="font-weight: bold; color:#A1A0A0;">Perbandingan Harga Beli - Harga Jual - Untung/Rugi</h5>

          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
              <i class="fas fa-minus"></i>
            </button>
          </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <div class="row">
            <div class="col-md-8">
              <p class="text-center">
                {{-- <strong>Sales: 1 Jan, 2014 - 30 Jul, 2014</strong> --}}
              </p>

              <div class="chart">
                <!-- Sales Chart Canvas -->
                <canvas id="salesChart" height="180" style="height: 180px;"></canvas>
              </div>
              <!-- /.chart-responsive -->
            </div>
            <!-- /.col -->
            <div class="col-md-4">
              <p class="text-center">
                <strong>Tingkat Penyelesaian Tujuan</strong>
              </p>

              <div class="progress-group">
                Sales
                <span class="float-right"><b>{{ $RecentlyOfTotalSales }}</b>/2000</span>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-primary" style="width: {{ $RecentlyOfTotalSales }}%"></div>
                </div>
              </div>
              <!-- /.progress-group -->

              <div class="progress-group">
                Voucher Aktif
                <span class="float-right"><b>{{ $RecentlyOfTotalReport }}</b>/2000</span>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-danger" style="width: {{ $RecentlyOfTotalReport }}%"></div>
                </div>
              </div>

              <!-- /.progress-group -->
              <div class="progress-group">
                <span class="progress-text">Produk</span>
                <span class="float-right"><b>{{ $RecentlyOfTotalProduct }}</b>/2000</span>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-success" style="width: {{ $RecentlyOfTotalProduct }}%"></div>
                </div>
              </div>

              <!-- /.progress-group -->
              <div class="progress-group">
                Pengguna Terdaftar
                <span class="float-right"><b>{{ $RecentlyOfTotalUserTerdaftar }}</b>/2000</span>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-warning" style="width: {{ $RecentlyOfTotalUserTerdaftar }}%"></div>
                </div>
              </div>
              <!-- /.progress-group -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </div>
        <!-- ./card-body -->
        <div class="card-footer">
          <div class="row">
            <div class="col-sm-4 col-6">
              <div class="description-block border-right">
                {{-- <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 17%</span> --}}
                <h5 class="description-header">Rp{{number_format($hargaBeli,0,',' , '.')}}</h5>
                <span class="description-text" style="font-weight: bold; color: rgba(60,141,188,0.9);">TOTAL HARGA BELI</span>
              </div>
              <!-- /.description-block -->
            </div>
            <!-- /.col -->
            <div class="col-sm-4 col-6">
              <div class="description-block border-right">
                {{-- <span class="description-percentage text-warning"><i class="fas fa-caret-left"></i> 0%</span> --}}
                <h5 class="description-header">Rp{{number_format($hargaJual,0,',' , '.')}}</h5>
                <span class="description-text" style="font-weight: bold; color: rgba(60,141,188,0.9);">TOTAL HARGA JUAL</span>
              </div>
              <!-- /.description-block -->
            </div>
            <!-- /.col -->
            {{-- <div class="col-sm-4 col-6">
              <div class="description-block border-right">
                <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 20%</span>
                <h5 class="description-header">$24,813.53</h5>
                <span class="description-text">TOTAL PROFIT</span>
              </div>
              <!-- /.description-block -->
            </div> --}}
            <!-- /.col -->
            <div class="col-sm-4 col-6">
              <div class="description-block">
                {{-- <span class="description-percentage text-danger"><i class="fas fa-caret-down"></i> 18%</span> --}}
                <h5 class="description-header">Rp{{number_format($Untung,0,',' , '.')}}</h5>
                <span class="description-text" style="font-weight: bold; color: rgba(60,141,188,0.9);">TOTAL UNTUNG</span>
              </div>
              <!-- /.description-block -->
            </div>
          </div>
          <!-- /.row -->
        </div>
        <!-- /.card-footer -->
      </div>
      <!-- /.card -->
    </div>
    <!-- /.col -->
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="card">
        <div class="card-header border-0">
          <div class="d-flex justify-content-between">
            <h3 class="card-title" style="font-weight: bold; color:#A1A0A0;">Kategori Penjualan Tertinggi</h3>
            {{-- <a href="javascript:void(0);">View Report</a> --}}
          </div>
        </div>
        <div class="card-body">
          {{-- <div class="d-flex">
            <p class="d-flex flex-column">
              <span class="text-bold text-lg">820</span>
              <span>Visitors Over Time</span>
            </p>
            <p class="ml-auto d-flex flex-column text-right">
              <span class="text-success">
                <i class="fas fa-arrow-up"></i> 12.5%
              </span>
              <span class="text-muted">Since last week</span>
            </p>
          </div> --}}
          <!-- /.d-flex -->

          <div class="position-relative mb-4">
            <canvas id="visitors-chart" height="300"></canvas>
          </div>

          {{-- <div class="d-flex flex-row justify-content-end">
            <span class="mr-2">
              <i class="fas fa-square text-primary"></i> This Week
            </span>
            <span>
              <i class="fas fa-square text-gray"></i> Last Week
            </span>
          </div> --}}
        </div>
      </div>
    </div>
    <!-- /.col-md-6 -->
    <div class="col-lg-6">
      <div class="card">
        <div class="card-header border-0">
          <div class="d-flex justify-content-between">
            <h3 class="card-title" style="font-weight: bold; color:#A1A0A0;">Perbandingan Cara Pembayaran</h3>
            {{-- <a href="javascript:void(0);">View Report</a> --}}
          </div>
        </div>
        <div class="card-body">
          <div class="d-flex">
            <p class="d-flex flex-column">
              <span class="text-bold text-lg" style="color:#007bff; font-weight:bolder;">Rp{{number_format($rpCash,0,',' , '.')}}</span>
              <span style="color:#A1A0A0;">Total Cash</span>
            </p>
            <p class="ml-auto d-flex flex-column text-right">
              <span class="text-success">
                Rp{{number_format($rpVoucher,0,',' , '.')}}
              </span>
              <span class="text-muted">Total Voucher</span>
            </p>
          </div>
          <!-- /.d-flex -->

          <div class="position-relative mb-4">
            <canvas id="sales-chart" height="205"></canvas>
          </div>

          <div class="d-flex flex-row justify-content-end">
            <span class="mr-2">
              <i class="fas fa-square text-primary"></i> Cash
            </span>

            <span>
              <i class="fas fa-square text-gray" style="background-color: #8f8d8d"></i> Voucher
            </span>
          </div>
        </div>
      </div>
      <!-- /.card -->

    </div>
    <!-- /.col-md-6 -->
  </div>

  <div class="row">
    <div class="col-lg-12">
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title" style="font-weight: bold; color:#A1A0A0;">Produk Penjualan Tertinggi</h3>
              {{-- <a href="javascript:void(0);">View Report</a> --}}
            </div>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <p class="d-flex flex-column">
                <span class="text-bold text-lg" style="color:#007bff; font-weight:bolder;">{{number_format($qtyProductHigh,0,',' , '.')}}</span>
                <span style="color:#A1A0A0;">Total Qty</span>
              </p>
            </div>
            <!-- /.d-flex -->

            <div class="position-relative mb-4">
              <canvas id="sales-chart2" height="200"></canvas>
            </div>

            {{-- <div class="d-flex flex-row justify-content-end">
              <span class="mr-2">
                <i class="fas fa-square text-primary"></i> Cash
              </span>

              <span>
                <i class="fas fa-square text-gray" style="background-color: #8f8d8d"></i> Voucher
              </span>
            </div> --}}
          </div>
        </div>
        <!-- /.card -->
      </div>
  </div>
@endsection
@section('Javascript')
<script>
      var chartUntungRugi = @json($chartUntungRugi);

    // Process the data as needed for the chart
    var labels = chartUntungRugi.map(profitOrNah => profitOrNah.idSales);
    var hargaBeli = chartUntungRugi.map(profitOrNah => profitOrNah.hargaBeli);
    var hargaJual = chartUntungRugi.map(profitOrNah => profitOrNah.hargaJual);
    var Untung = chartUntungRugi.map(profitOrNah => profitOrNah.Untung);
   var salesChartCanvas = $('#salesChart').get(0).getContext('2d')

    var salesChartData = {
    labels: labels,
    datasets: [
        {
        label: 'Harga Beli',
        backgroundColor: 'rgba(60,141,188,0.9)',
        borderColor: 'rgba(60,141,188,0.8)',
        pointRadius: false,
        pointColor: '#3b8bba',
        pointStrokeColor: 'rgba(60,141,188,1)',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(60,141,188,1)',
        data: hargaBeli
        },
        {
        label: 'Untung Rugi',
        backgroundColor: 'rgba(210, 214, 222, 1)',
        borderColor: 'rgba(210, 214, 222, 1)',
        pointRadius: false,
        pointColor: 'rgba(210, 214, 222, 1)',
        pointStrokeColor: '#c1c7d1',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(220,220,220,1)',
        data: Untung
        },

        {
        label: 'Harga Jual',
        backgroundColor: '#8f8d8d',
        borderColor: '#8f8d8d',
        pointRadius: false,
        pointColor: '#8f8d8d',
        pointStrokeColor: '#8f8d8d',
        pointHighlightFill: '#fff',
        pointHighlightStroke: '#8f8d8d',
        data: hargaJual
        },
    ]
    }

    var salesChartOptions = {
    maintainAspectRatio: false,
    responsive: true,
    legend: {
        display: false
    },
    scales: {
        xAxes: [{
        gridLines: {
            display: false
        }
        }],
        yAxes: [{
        gridLines: {
            display: false
        }
        }]
    }
    }

    // This will get the first returned node in the jQuery collection.
    // eslint-disable-next-line no-unused-vars
    var salesChart = new Chart(salesChartCanvas, {
    type: 'line',
    data: salesChartData,
    options: salesChartOptions
    })
</script>
<script>
    var ticksStyle = {
    fontColor: '#A1A0A0',
    fontStyle: 'bold'
  }

  var mode = 'index'
  var intersect = true

  var chartData = @json($chartData);

    // Process the data as needed for the chart
    var labels = chartData.map(item => item.idSales);
    var dataRpCash = chartData.map(item => item.rpCash);
    var dataRpVoucher = chartData.map(item => item.rpVoucher);

  var $salesChart = $('#sales-chart')
  // eslint-disable-next-line no-unused-vars
  var salesChart = new Chart($salesChart, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Cash',
          backgroundColor: '#007bff',
          borderColor: '#007bff',
          data: dataRpCash
        },
        {
          label: 'Voucher',
          backgroundColor: '#8f8d8d',
          borderColor: '#8f8d8d',
          data: dataRpVoucher
        }
      ]
    },
    options: {
      maintainAspectRatio: false,
      tooltips: {
        mode: mode,
        intersect: intersect
      },
      hover: {
        mode: mode,
        intersect: intersect
      },
      legend: {
        display: false
      },
      scales: {
        yAxes: [{
          // display: false,
          gridLines: {
            display: true,
            lineWidth: '4px',
            color: '#ffffff',
            zeroLineColor: 'transparent'
          },
          ticks: $.extend({
            beginAtZero: true,

            // Include a dollar sign in the ticks
            callback: function (value) {
              if (value >= 10000) {
                value /= 1000
                value += 'k'
              }

              return 'Rp' + value
            },
            fontColor: '#ffffff'
          }, ticksStyle)
        }],
        xAxes: [{
          display: true,
          gridLines: {
            display: false
          },
          ticks: ticksStyle,
        }]

      }
    }
  })
</script>
<script>
var categoryQty = @json($categoryQty);

// Process the data as needed for the chart
var labelsQty = categoryQty.map(x => x.idProductHighCategory);
var dataCategory = categoryQty.map(x => x.namaKategori);
var dataQtyCategory = categoryQty.map(x => x.qtyKategori);

var $visitorsChart = $('#visitors-chart')
// eslint-disable-next-line no-unused-vars
var visitorsChart = new Chart($visitorsChart, {
  type: 'doughnut', // Change this to 'doughnut'
  data: {
    labels: dataCategory,
    datasets: [{
      data: dataQtyCategory,
      backgroundColor: [
        '#ffc107',
        '#28a745',
        '#dc3545',
        '#007bff',
        '#17a2b8',
      ],
      borderColor: '#545454',
      borderWidth: 1,
      ticks: ticksStyle,
    }]
  },
  options: {
    maintainAspectRatio: false,
    tooltips: {
      mode: 'index',
      intersect: false,
      bodyFontColor: '#A1A0A0', // Font color for tooltip
      titleFontColor: '#A1A0A0', // Font color for tooltip title
    },
    legend: {
      display: true,
      position: 'bottom',
      labels: {
        fontColor: '#A1A0A0' // Font color for legend labels
      }
    },
    plugins: {
      datalabels: {
        color: '#A1A0A0', // Font color for data labels inside chart
        font: {
          weight: 'bold'
        }
      }
    }
 }
})
</script>
<script>
    var chartDataHighProduct = @json($productQty);

    // Process the data as needed for the chart
    var labels = chartDataHighProduct.map(y => y.namaProduct);
    var dataQtyProduct = chartDataHighProduct.map(y => y.qtyProduct);

  var $salesChart2 = $('#sales-chart2')
  // eslint-disable-next-line no-unused-vars
  var salesChart2 = new Chart($salesChart2, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Cash',
          backgroundColor: '#28a745',
          borderColor: '#28a745',
          data: dataQtyProduct
        },
      ]
    },
    options: {
      maintainAspectRatio: false,
      tooltips: {
        mode: mode,
        intersect: intersect
      },
      hover: {
        mode: mode,
        intersect: intersect
      },
      legend: {
        display: false
      },
      scales: {
        yAxes: [{
          // display: false,
          gridLines: {
            display: true,
            lineWidth: '4px',
            color: 'rgba(0, 0, 0, .2)',
            zeroLineColor: 'transparent'
          },
          ticks: $.extend({
            beginAtZero: true,
            suggestedMax: 50
          }, ticksStyle)
        }],
        xAxes: [{
          display: true,
          gridLines: {
            display: false
          },
          ticks: ticksStyle,
        }]

      }
    }
  })
</script>
@endsection

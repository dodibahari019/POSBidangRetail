<!DOCTYPE html>
<html lang="en" >

<head>

  <meta charset="UTF-8">
  <title>Cetak Struk</title>
  <link rel="icon" href="dist/img/AdminLTELogo.png">
  {{-- <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono&display=swap" rel="stylesheet"> --}}
  <style>
    @font-face {
        font-family: 'FakeReceipt';
        src: url('/fonts/FAKERECE.TTF'); /* pastikan path-nya benar */
    }

    * {
        font-family: 'FakeReceipt', monospace;
    }

    @media print {
        .page-break { display: block; page-break-before: always; }
    }
          #invoice-POS {
      box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
      padding: 0.5mm;
      margin: 0 auto;
      width: 40mm;
      background: #FFF;
    }
    #invoice-POS ::selection {
      background: #f31544;
      color: #FFF;
    }
    #invoice-POS ::moz-selection {
      background: #f31544;
      color: #FFF;
    }
    #invoice-POS h1 {
      font-size: 1.5em;
      color: #222;
    }
    #invoice-POS h2 {
      font-size: .9em;
    }
    #invoice-POS h3 {
      font-size: 1.2em;
      font-weight: 300;
      line-height: 2em;
    }
    #invoice-POS p {
      font-size: .7em;
      color: black;
      font-weight: 550;
      line-height: 1.2em;
    }
    #invoice-POS #top, #invoice-POS #mid, #invoice-POS #bot {
      /* Targets all id with 'col-' */
      border-bottom: 1px solid #EEE;
    }
    #invoice-POS #top {
      min-height: 100px;
    }
    #invoice-POS #mid {
      min-height: 80px;
    }
    #invoice-POS #bot {
      min-height: 50px;
    }
    #invoice-POS #top .logo {
      height: 40px;
      width: 150px;
      /* background: url('/img/logmart3.jpg') no-repeat; */
      background-size: 150px 40px;
    }
    #invoice-POS .clientlogo {
      float: left;
      height: 60px;
      width: 60px;
      /* background: url('/img/logmart.3.jpg') no-repeat; */
      background-size: 60px 60px;
      border-radius: 50px;
    }
    #invoice-POS .info {
      display: block;
      margin-left: 0;
    }
    #invoice-POS .title {
      float: right;
    }
    #invoice-POS .title p {
      text-align: right;
    }
    #invoice-POS table {
      width: 100%;
      border-collapse: collapse;
    }
    #invoice-POS .tabletitle {
      font-size: .6em;
      background: #EEE;
    }
    #invoice-POS .service {
      border-bottom: 1px solid #EEE;
    }
    #invoice-POS .item {
      width: 24mm;
    }
    #invoice-POS .itemtext {
      font-size: .6em;
      margin: 0px;
    }
    #invoice-POS #legalcopy {
      margin-top: 5mm;
    }
    .textR{
      text-align: right;
    }
  </style>

  <script>
  window.console = window.console || function(t) {};
</script>



  <script>
  if (document.location.search.match(/type=embed/gi)) {
    window.parent.postMessage("resize", "*");
  }
</script>


</head>

<body translate="no" >
  <div id="invoice-POS">
  <div style="text-align: center;" style="margin-top:10px;">
    <label style=" font-size:small; font-weight:bold; font-family: 'FakeReceipt';">SHADOWBITES</label>
  </div>
  <div class="mb-1" style="text-align: center; margin-top:-5px;">
    <label style="font-size:x-small;font-weight:700;">Tanggal:&nbsp;{{ $tanggalStruk }}</label>
  </div>
  <div class="mb-1" style="margin-top:5px;">
    <label style="font-size:x-small;font-weight:700;">No Bill:&nbsp;{{ $nomorCetakStruk }}</label>
  </div>
    <div id="bot">
        <div id="table">
            <table>
                <tr class="tabletitle">
                    <td class="item"><h2>ITEM</h2></td>
                    <td class="Hours"><h2>QTY</h2></td>
                    <td class="Rate"><h2>HRG</h2></td>
                    <td class="Rate" style="text-align:center;"><h2>TOT</h2></td>
                </tr>

                @foreach($data as $dt)
                <tr class="service">
                    <td class="tableitem"><p class="itemtext">{{ $dt->namaProduct }}</p></td>
                    <td class="tableitem"><p class="itemtext">{{number_format($dt->qtyReceipt)}}</p></td>
                    <td class="tableitem textR"><p class="itemtext">{{number_format($dt->hargaJual,0, ',' , '.')}}</p></td>
                    <td class="tableitem textR"><p class="itemtext">{{number_format($dt->subTotal,0, ',' , '.')}}</p></td>
                </tr>
                @endforeach

                <tr class="tabletitle">
                    <td></td>
                    <td class="Rate"><h2>Total</h2></td>
                    <td></td>
                    <td class="payment textR"><h2>{{number_format((int)$totAll,0, ',' , '.')}}</h2></td>
                </tr>
                <tr class="service">
                    <td class="tableitem"><p class="itemtext">Voucher</p></td>
                    <td></td>
                    <td></td>
                    <td class="tableitem textR"><p class="itemtext">{{ $kodeVoucher }}</p></td>
                </tr>
                <tr class="service">
                    <td class="tableitem"><p class="itemtext">Diskon</p></td>
                    <td></td>
                    <td></td>
                    <td class="tableitem textR"><p class="itemtext ">{{number_format((int)$totalDiskon,0, ',' , '.')}}</p></td>
                </tr>
                <tr class="service">
                    <td class="tableitem"><p class="itemtext">Dibayar</p></td>
                    <td></td>
                    <td></td>
                    <td class="tableitem textR"><p class="itemtext">{{number_format((int)$rpBayar,0, ',' , '.')}}</p></td>
                </tr>
                <tr class="service">
                    <td class="tableitem"><p class="itemtext">CASH</p></td>
                    <td></td>
                    <td></td>
                    <td class="tableitem textR"><p class="itemtext">{{number_format((int)$rpCash,0, ',' , '.')}}</p></td>
                </tr>
                <tr class="service">
                    <td class="tableitem"><p class="itemtext">Kembali</p></td>
                    <td></td>
                    <td></td>
                    <td class="tableitem textR"><p class="itemtext">{{number_format((int)$kembalian,0, ',' , '.')}}</p></td>
                </tr>
            </table>
        </div>
    </div>
  </div>

</body>
 <script>
    window.print();
 </script>
</html>

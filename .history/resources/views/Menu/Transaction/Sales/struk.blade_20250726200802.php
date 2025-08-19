<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cetak Struk</title>
  <style>
    /* Atur ukuran cetak kertas thermal */
    @page {
      size: 58mm auto;  /* Panjang auto, lebar sesuai kertas */
      margin: 0mm;       /* Hilangkan margin default browser */
    }

    /* Umum */
    * {
      font-family: "Courier New", monospace;
      font-size: 10px;
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
    }

    #invoice-POS {
      width: 58mm;
      padding: 5px;
      margin: auto;
      background: #fff;
    }

    h1, h2, h3, p {
      margin: 0;
      padding: 0;
    }

    .text-center {
      text-align: center;
    }

    .text-right {
      text-align: right;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    .tabletitle {
      background: #eee;
      font-weight: bold;
    }

    .itemtext {
      font-size: 10px;
    }

    .service {
      border-bottom: 1px dashed #999;
    }

    #legalcopy {
      margin-top: 5mm;
      text-align: center;
      font-size: 9px;
    }
  </style>
</head>

<body>
  <div id="invoice-POS">
    <div class="text-center" style="margin-bottom: 5px;">
      <strong>SHADOWBITES</strong><br>
      <span>Tanggal: {{ $tanggalStruk }}</span><br>
      <span>No Bill: {{ $nomorCetakStruk }}</span>
    </div>

    <table>
      <thead>
        <tr class="tabletitle">
          <td>ITEM</td>
          <td>QTY</td>
          <td class="text-right">HRG</td>
          <td class="text-right">TOT</td>
        </tr>
      </thead>
      <tbody>
        @foreach($data as $dt)
        <tr class="service">
          <td class="itemtext">{{ $dt->namaProduct }}</td>
          <td class="itemtext">{{ number_format($dt->qtyReceipt) }}</td>
          <td class="itemtext text-right">{{ number_format($dt->hargaJual, 0, ',', '.') }}</td>
          <td class="itemtext text-right">{{ number_format($dt->subTotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr class="tabletitle">
          <td colspan="3"><strong>Total</strong></td>
          <td class="text-right"><strong>{{ number_format((int)$totAll, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
          <td class="itemtext">Voucher</td><td colspan="2"></td>
          <td class="text-right itemtext">{{ $kodeVoucher }}</td>
        </tr>
        <tr>
          <td class="itemtext">Diskon</td><td colspan="2"></td>
          <td class="text-right itemtext">{{ number_format((int)$totalDiskon, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td class="itemtext">Dibayar</td><td colspan="2"></td>
          <td class="text-right itemtext">{{ number_format((int)$rpBayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td class="itemtext">CASH</td><td colspan="2"></td>
          <td class="text-right itemtext">{{ number_format((int)$rpCash, 0, ',', '.') }}</td>
        </tr>
        <tr>
          <td class="itemtext">Kembali</td><td colspan="2"></td>
          <td class="text-right itemtext">{{ number_format((int)$kembalian, 0, ',', '.') }}</td>
        </tr>
      </tfoot>
    </table>

    <div id="legalcopy">
      <p>-- Terima kasih --</p>
    </div>
  </div>

  <script>
    window.onload = function () {
      window.print();
    };
  </script>
</body>
</html>

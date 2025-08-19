<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cetak Struk</title>
  <style>
    @font-face {
      font-family: 'FakeReceipt';
      src: url('/FAKERECE.TTF') format('truetype');
    }

    * {
      font-family: 'FakeReceipt', monospace;
    }

    html, body {
      margin: 0;
      padding: 0;
      background: white;
    }

    #invoice-POS {
      width: 58mm;
      margin: 0 auto;
      padding: 5px;
      background: white;
    }

    #invoice-POS h1, h2, h3, p {
      margin: 0;
      padding: 0;
    }

    #invoice-POS table {
      width: 100%;
      border-collapse: collapse;
    }

    .text-center {
      text-align: center;
    }

    .text-right {
      text-align: right;
    }

    .itemtext {
      font-size: 10px;
      line-height: 1.2em;
    }

    .tabletitle {
      background: #EEE;
      font-weight: bold;
      font-size: 10px;
    }

    .service {
      border-bottom: 1px dashed #CCC;
    }

    @media print {
      body {
        margin: 0;
        padding: 0;
        font-size: 10px;
      }

      #invoice-POS {
        width: 58mm;
        box-shadow: none;
        margin: 0;
        padding: 0;
      }
    }
  </style>
</head>

<body>
  <div id="invoice-POS">
    <div class="text-center">
      <p style="font-weight: bold;">SHADOWBITES</p>
      <p>Tanggal: {{ $tanggalStruk }}</p>
      <p>No Bill: {{ $nomorCetakStruk }}</p>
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

        <tr class="tabletitle">
          <td colspan="2">Total</td>
          <td colspan="2" class="text-right">{{ number_format((int)$totAll, 0, ',', '.') }}</td>
        </tr>
        <tr class="service">
          <td class="itemtext">Voucher</td>
          <td colspan="3" class="itemtext text-right">{{ $kodeVoucher }}</td>
        </tr>
        <tr class="service">
          <td class="itemtext">Diskon</td>
          <td colspan="3" class="itemtext text-right">{{ number_format((int)$totalDiskon, 0, ',', '.') }}</td>
        </tr>
        <tr class="service">
          <td class="itemtext">Dibayar</td>
          <td colspan="3" class="itemtext text-right">{{ number_format((int)$rpBayar, 0, ',', '.') }}</td>
        </tr>
        <tr class="service">
          <td class="itemtext">Cash</td>
          <td colspan="3" class="itemtext text-right">{{ number_format((int)$rpCash, 0, ',', '.') }}</td>
        </tr>
        <tr class="service">
          <td class="itemtext">Kembali</td>
          <td colspan="3" class="itemtext text-right">{{ number_format((int)$kembalian, 0, ',', '.') }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <script>
    window.print();
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Tiket Kereta Api</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  {{-- <style>
    .ticket-card {
      max-width: 600px;
      margin: 30px auto;
      border: 2px dashed #0d6efd;
    }
    .qr-code {
      width: 120px;
      height: 120px;
    }
  </style> --}}
</head>
<body class="bg-light">

<div class="card ticket-card shadow">
  <div class="card-header bg-primary text-white text-center">
    <h4 class="mb-0">Tiket Kereta Api</h4>
    <small>PT. PENDALUNGAN EXPRESS</small>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-6">
        <strong>Nama Penumpang:</strong><br>
        {{$data->penumpang->nama}}
      </div>
      <div class="col-6 text-end">
        <strong>Kode Booking:</strong><br>
        PDLNGN{{$data->id}}
      </div>
    </div>
    <hr>
    <div class="row mb-3">
      <div class="col-6">
        <strong>Kereta:</strong><br>
        {{$data->tiket->namakereta}}
      </div>
      <div class="col-6 text-end">
        <strong>Kelas:</strong><br>
        {{$data->tiket->kelas}}
      </div>
    </div>
    <hr>
    <div class="row mb-3">
      <div class="col-6">
        <strong>Berangkat:</strong><br>
        {{$data->tiket->dari}}<br>
        {{$data->tanggalberangkat}}, {{$data->tiket->jamberangkat}}
      </div>
      <div class="col-6 text-end">
        <strong>Tiba:</strong><br>
        {{$data->tiket->ke}}<br>
        {{$data->tanggalberangkat}}, {{$data->tiket->jamtiba}}
      </div>
    </div>
    <hr>
    <div class="row mb-3">
      <div class="col-6">
        <strong>Harga:</strong><br>
        IDR {{number_format($data->totalbayar, 0,'.','.')}}
        <small class="text-muted">(Bayar Ditempat)</small>
      </div>
      <div class="col-6 text-end">
        <strong>Jumlah Penumpang:</strong><br>
        {{$data->jumlahpenumpang}} orang
      </div>
    </div>
    {{-- <div class="text-center mt-4">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=PDLNGN{{$data->id}}" 
           alt="QR Code" class="qr-code">
      <p class="mt-2"><small>Scan untuk validasi tiket</small></p>
    </div> --}}
  </div>
  <div class="card-footer text-center text-muted">
    Terima kasih telah menggunakan layanan PT. PENDALUNGAN EXPRESS
  </div>
</div>

</body>
</html>

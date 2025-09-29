<h5>Nama Penumpang: {{$data->penumpang->nama}}</h5>
<h5>Kode Booking: PDLNGN{{$data->id}}</h5>
<h5>Kereta: {{$data->tiket->namakereta}}</h5>
<h5>Kelas: {{$data->tiket->kelas}}</h5>
<h5>Berangkat: {{$data->tiket->dari}} {{$data->tanggalberangkat}}, {{$data->tiket->jamberangkat}}</h5>
<h5>Tiba: {{$data->tiket->ke}} {{$data->tanggalberangkat}}, {{$data->tiket->jamtiba}}</h5>
<h5>Harga: IDR {{number_format($data->totalbayar, 0,'.','.')}}</h5>
<h5>Jumlah Penumpang: {{$data->jumlahpenumpang}} orang</h5>
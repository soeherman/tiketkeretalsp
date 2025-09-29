@extends('index')
@section('konten')
    {{-- <div class="container mt-4">
        <div class="bgatas"></div>
        <div class="row d-flex justify-content-center" style="margin-top: -3rem">
            <div class="col-md-11">
                <div class="card border-0 shadow" style="border-radius: 20px !important;">
                    <div class="card-body">
                        <h5 class="card-title">Tiket Murah!!!</h5>
                        <p class="card-text">Nikmati pengalaman menyenangkan menggunakan Pendalungan Express.</p>

                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="container mt-4">
        @foreach ($data as $d)
            <div class="card my-2">
                <div class="card-body">
                    <div class="row">
                        <!-- Kiri -->
                        <div class="col-md-8">
                            <h6 class="fw-bold mb-1">{{$d->namakereta}}</h6>
                            <p class="text-muted mb-3">{{$d->kelas}}</p>

                            <div class="d-flex align-items-center">
                                <!-- Waktu & Kota Kiri -->
                                <div class="text-center me-3">
                                    <h4 class="fw-bold mb-0">{{$d->jamberangkat}}</h4>
                                    <small class="text-muted">{{$d->dari}}</small>
                                </div>

                                <!-- Garis dengan durasi -->
                                <div class="flex-grow-1 d-flex align-items-center">
                                    <div class="w-100 border-bottom position-relative">
                                        <span
                                            class="position-absolute top-50 start-50 translate-middle text-muted small bg-white px-2">
                                            {{$d->durasi}} jam</span>
                                    </div>
                                </div>

                                <!-- Waktu & Kota Kanan -->
                                <div class="text-center ms-3">
                                    <h4 class="fw-bold mb-0">{{$d->jamtiba}}</h4>
                                    <small class="text-muted">{{$d->ke}}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Kanan -->
                        <div class="col-md-4 text-end d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="fw-bold text-danger mb-0">IDR {{number_format($d->harga, 0,'.','.')}}</h5>
                                <small class="text-muted">/pax</small>
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-primary">{{$d->kouta}} kursi</span>
                                <p class="text-success small mb-0">Yuk berangkat</p>
                            </div>
                            <a href="{{url('pesan/'.$d->id)}}" class="text-primary small fw-bold mt-2">Lihat detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div> --}}

    <div class="container">
        @foreach ($data as $d)
            <div class="card my-3">
                <div class="card-body">
                    <h4>{{$d->namakereta}}</h4>
                    <p>{{$d->kelas}}</p>
                    <h5>{{$d->dari}} - {{$d->ke}} ({{$d->jamberangkat}} - {{$d->jamtiba}})</h5>
                    <p>Durasi {{$d->durasi}} jam</p>
                    <hr>
                    <p>IDR {{number_format($d->harga, 0,'.','.')}}</p>
                    <p>Kouta {{$d->kouta}} kursi</p>
                    <hr>
                    <a href="{{url('pesan/'.$d->id)}}" class="text-primary small fw-bold mt-2">Lihat detail</a>
                </div>
            </div>
        @endforeach
    </div>  
@endsection



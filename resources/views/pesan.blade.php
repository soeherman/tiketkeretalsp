@extends('index')
@section('konten')
<form action="{{url('pesan')}}" method="post">
    {{csrf_field()}}
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-3 mt-3">
                    <div class="card-body pb-2">
                        <p>Anda akan memesan tiket <b class="text-primary">{{$d->namakereta}}</b> dengan tujuan <b>{{$d->dari}} - {{$d->ke}}</b></p>
                    </div>
                </div>
                <h5 class="card-title mt-3">Informasi Pemesanan</h5>
                <small>Pastikan data yang anda masukkan benar</small>
                <div class="card border-0 shadow-sm rounded-3 mt-3">
                    <div class="card-body">
                            <input type="hidden" name="id" value="{{$d->id}}">
                            <div class="form-group my-2">
                                <label>Nama pemesan</label>
                                <input type="text" class="form-control" name="namapemesan" placeholder="Nama Pemesan">
                            </div>
                            <div class="form-group my-3">
                                <label>No. HP</label>
                                <input type="text" class="form-control" name="nohp" placeholder="No. HP">
                            </div>
                            <div class="form-group my-2">
                                <label>Jumlah penumpang</label>
                                <input type="number" class="form-control" name="jumlahpenumpang" placeholder="Jumlah penumpang">
                            </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 mt-3">
                    <div class="card-body">
                        <input type="submit" class="btn btn-primary w-100" value="Pesan Sekarang">
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <!-- Kereta info -->
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <h6 class="mb-0">{{$d->dari}} - {{$d->ke}}</h6>
                                <small class="text-muted">{{$d->kelas}}</small>
                            </div>
                        </div>

                        <!-- Info Refund -->
                        <div class="alert alert-primary py-2 small mb-3">
                            <i class="bi bi-info-circle"></i>
                            Baca dulu <strong>Kebijakan Refund dan Reschedule</strong> tiket kereta api
                            <a href="#" class="text-decoration-none">disini</a>
                        </div>

                        <!-- Harga -->
                        <div class="d-flex justify-content-between border-top pt-3">
                            <span class="fw-semibold">Harga</span>
                            <span class="fw-bold text-dark">IDR {{number_format($d->harga, 0,'.','.')}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

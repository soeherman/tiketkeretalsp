@extends('index')
@section('konten')
    <form action="{{ url('cetaktiket') }}" method="post">
        {{csrf_field()}}
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <h5 class="card-title mt-3">Lupa cetak bukti!</h5>
                    <small>Masukkan nomor pemesanan anda dan simpan e-tiket anda</small>
                    <div class="card border-0 shadow-sm rounded-3 mt-3">
                        <div class="card-body">
                            <div class="form-group my-2">
                                <label>Nomor pemesanan</label>
                                <input type="text" class="form-control" name="nomorpesanan"
                                    placeholder="Masukkan nomor pemesanan">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-3 mt-3">
                        <div class="card-body">
                            <input type="submit" class="btn btn-primary w-100" value="Cetak Sekarang">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

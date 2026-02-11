@extends('layouts.app')
@section('content')
<div class="container">

    <h3 class="mb-4">Dashboard Siswa</h3>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="row">

        <div class="col-md-4">
            <div class="card shadow border-start border-5 border-primary">
                <div class="card-body text-center">
                    <h5>Total Aspirasi</h5>
                    <h2>{{$total}}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-start border-5 border-warning">
                <div class="card-body text-center">
                    <h5>Diproses</h5>
                    <h2 class="text-warning">{{$diproses}}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-start border-5 border-success">
                <div class="card-body text-center">
                    <h5>Selesai</h5>
                    <h2 class="text-success">{{$selesai}}</h2>
                </div>
            </div>
        </div>

    </div>

    <hr class="my-4">

    <a href="{{ route('student.create')}}" class="btn btn-danger">
        + Buat Aspirasi Baru
    </a>

    <a href="{{ route('student.index')}}" class="btn btn-outline-secondary">
        Lihat History Aspirasi
    </a>

</div>
@endsection
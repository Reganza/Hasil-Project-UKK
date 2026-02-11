@extends('layouts.app')
@section('content')
<div class="container">

    <h3 class="mb-4">Dashboard Admin Sarpras</h3>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="row">

        <div class="col-md-3">
            <div class="card shadow border-start border-primary border-4">
                <div class="card-body text-center">
                    <h6>Total Aspirasi</h6>
                    <h2>{{$total}}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-start border-danger border-4">
                <div class="card-body text-center">
                    <h6>Menunggu</h6>
                    <h2 class="text-danger">{{$menunggu}}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-start border-warning border-4">
                <div class="card-body text-center">
                    <h6>Diproses</h6>
                    <h2 class="text-warning">{{$diproses}}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-start border-success border-4">
                <div class="card-body text-center">
                    <h6>Selesai</h6>
                    <h2 class="text-success">{{$selesai}}</h2>
                </div>
            </div>
        </div>

    </div>

    <hr class="my-4">

    <div class="card shadow">
        <div class="card-body">
            <h5>Menu Cepat</h5>

            <a href="{{ route('admin.create')}}" class="btn btn-danger mt-2">
                + Tambah Kategori
            </a>


            <a href="{{ route('admin.index')}}" class="btn btn-outline-secondary mt-2">
                Kelola Data Aspirasi
            </a>
        </div>
    </div>

</div>
@endsection
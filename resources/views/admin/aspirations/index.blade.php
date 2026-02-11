@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Daftar Aspirasi</h3>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    <table class="table">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$d->nis}}</td>
            <td>{{$d->category->ket_kategori}}</td>
            <td>{{$d->status}}</td>
            <td>
                <a href="{{route('admin.edit',$d->id)}}" class="btn btn-info">Detail</a>
            </td>
        </tr>
        @endforeach
    </table>
    <a href="{{route('dashboard.index')}}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
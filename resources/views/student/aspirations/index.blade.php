@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>History Aspirasi</h3>
    <table class="table">
        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Feedback</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$d->category->ket_kategori}}</td>
            <td>{{$d->lokasi}}</td>
            <td>
                <span class="badge text-bg-{{ $d->status=='menunggu' ? 'warning' : ($d->status=='diproses' ? 'info' : 'success') }}">

                    {{$d->status}}
                </span>
            </td>
            <td>{{$d->feedback}}</td>
        </tr>
        @endforeach
    </table>
    <a href="{{route('dashboard.index')}}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
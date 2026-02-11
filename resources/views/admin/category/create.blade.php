@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Buat Kategori</h3>

    <form method="POST" action="{{route('admin.store')}}">
        @csrf

        <label>Kategori</label>
        <input type="text" class="form-control" name="ket_kategori">

        <button class="btn btn-primary mt-3">Submit</button>
    </form>
</div>
@endsection
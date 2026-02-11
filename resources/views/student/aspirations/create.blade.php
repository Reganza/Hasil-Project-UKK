@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <form action="{{ route('student.store') }}" method="POST">
        @csrf

        <input type="text" name="nis" class="form-control mb-2" placeholder="NIS">

        <select name="id_category" class="form-control mb-2">
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->ket_kategori }}</option>
            @endforeach
        </select>

        <input type="text" name="lokasi" class="form-control mb-2" placeholder="Lokasi">

        <textarea name="ket" class="form-control mb-2"></textarea>

        <button class="btn btn-success">Submit</button>
    </form>
</div>
@endsection
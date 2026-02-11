@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Aspirasi</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- NIS -->
        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control"
                   value="{{ old('nis', $data->nis) }}" readonly>
        </div>

        <!-- Kategori -->
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" class="form-control"
                   value="{{ $data->category->ket_kategori }}" readonly>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="menunggu" {{ $data->status == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="diproses" {{ $data->status == 'diproses' ? 'selected' : '' }}>
                    Diproses
                </option>
                <option value="selesai" {{ $data->status == 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>
        </div>

        <!-- Feedback -->
        <div class="mb-3">
            <label class="form-label">Feedback</label>
            <textarea name="feedback" class="form-control" rows="4"
                placeholder="Masukkan feedback...">{{ old('feedback', $data->feedback) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

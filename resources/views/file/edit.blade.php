@extends('be.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-default">
            <div class="card-header">
                <h2>Ganti Nama File</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('file.update', $file) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Baru</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $file->original_name }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button class="btn btn-warning">Ganti Nama</button>
                    <a href="{{ route('file.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
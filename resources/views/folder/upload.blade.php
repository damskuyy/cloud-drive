@extends('be.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-default">
            <div class="card-header">
                <h2>Upload Folder</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('folder.upload.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ request('parent_id') }}">
                    <div class="mb-3">
                        <label for="folder" class="form-label">Pilih Folder (bisa banyak)</label>
                        <input type="file" name="folders[]" id="folder" class="form-control" webkitdirectory directory multiple>
                        @error('folders.*')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button class="btn btn-primary">Upload</button>
                    <a href="{{ route('folder.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
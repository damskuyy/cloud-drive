@extends('be.master')
@section('content')
<div class="container-fluid">
    <div class="card card-default">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="{{ route('folder.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $parent_id }}">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Folder</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Buat Folder</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
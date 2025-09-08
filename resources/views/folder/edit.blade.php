@extends('be.master')
@section('content')
<div class="container-fluid">
    <div class="card card-default">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="{{ route('folder.update', $folder->id) }}" method="POST">
                        @csrf @method('PUT')
                        <label>Nama Folder Baru:</label>
                        <input type="text" name="name" class="form-control" value="{{ $folder->name }}" required>
                        <button class="btn btn-info mt-2">Rename</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
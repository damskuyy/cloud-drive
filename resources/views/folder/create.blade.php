@extends('be.master')
@section('content')
<div class="container-fluid">
    <div class="card card-default">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="{{ route('folder.store') }}" method="POST">
                        @csrf
                        <label>Nama Folder :</label>
                        <input type="text" name="name" class="form-control" required>
                        <button class="btn btn-success mt-2">Buat Folder</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
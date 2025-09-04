@extends('be.master')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-default">
                <div class="card-header">
                    <a href="{{ route('folder.create') }}" class="btn btn-primary">Upload Folder</a>
                    <h2>List Folder</h2>
                    <a href="{{ route('folder.create') }}" class="btn btn-primary">Tambah Folder</a>
                </div>
                <div class="card-body">
                    <table id="productsTable" class="table table-hover table-product"
                        style="width:100%">
                        <thead>
                            <tr align="center">
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody align="center">
                            <tr>
                                <td>24547</td>
                                <td>
                                    <div class="dropdown">
                                        <a class="dropdown-toggle icon-burger-mini" href="#"
                                            role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right"
                                            aria-labelledby="dropdownMenuLink">
                                            <a class="dropdown-item" href="#">Hapus</a>
                                            <a class="dropdown-item" href="#">Bintangi</a>
                                            <a class="dropdown-item" href="#">Download</a>
                                            <a class="dropdown-item" href="#">Ganti Nama</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
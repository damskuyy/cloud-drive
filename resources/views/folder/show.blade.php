@extends('be.master')
@section('content')
<div class="row">
    <div class="col-12">
        <h3><i class="fa fa-folder"></i> {{ $folder->name }}</h3>
        <hr>
        <h5>Subfolder:</h5>
        <ul>
            @foreach($folder->children as $sub)
                <li>
                    <a href="{{ route('folder.show', $sub->id) }}">
                        <i class="fa fa-folder"></i> {{ $sub->name }}
                    </a>
                </li>
            @endforeach
        </ul>
        <h5>File:</h5>
        <table class="table table-hover table-product">
            <thead>
                <tr>
                    <th>Nama File</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($folder->files as $file)
                <tr>
                    <td>{{ $file->original_name }}</td>
                    <td>
                        <form action="{{ route('file.destroy', $file->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus file ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
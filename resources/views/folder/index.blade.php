@extends('be.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-default">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>List Folder</h2>
                <div>
                    <a href="{{ route('folder.upload') }}" class="btn btn-primary">Upload Folder</a>
                    <a href="{{ route('folder.create') }}" class="btn btn-success">Tambah Folder</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-hover table-product" style="width:100%">
                    <thead>
                        <tr align="center">
                            <th>Nama Folder</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($folders as $folder)
                        <tr>
                            <td style="text-align: center; vertical-align: middle;">
                                <a href="{{ route('folder.show', $folder->id) }}">
                                    <i class="fa fa-folder"></i> {{ $folder->name }}
                                </a>
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <div class="dropdown d-inline">
                                    <a class="dropdown-toggle icon-burger-mini" href="#" role="button" id="dropdownMenuLink{{ $folder->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{-- <i class="fa fa-ellipsis-v"></i> --}}
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink{{ $folder->id }}">
                                        <a class="dropdown-item" href="{{ route('folder.download', $folder) }}">Download</a>
                                        <a class="dropdown-item" href="{{ route('folder.edit', $folder) }}">Ganti Nama</a>
                                        <form action="{{ route('folder.destroy', $folder) }}" method="POST" class="form-hapus" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item btn-hapus">Hapus</button>
                                        </form>
                                        <a class="dropdown-item" href="#" onclick="toggleStar({{ $folder->id }}, this)">
                                                {{ $folder->is_starred ? 'Hapus Bintang' : 'Bintangi' }}
                                            </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleStar(folderId, el) {
        fetch(`/folder/${folderId}/star`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                swal('Berhasil', data.is_starred ? 'folder dibintangi!' : 'Bintang dihapus!', 'success')
                // setTimeout(() => location.reload(), 1000)
            }
        });
    }

    $(document).ready(function() {
        $('.table-product').DataTable();

        $('.btn-hapus').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var form = $(this).closest('form');
            swal({
                title: "Yakin ingin menghapus?",
                text: "folder ini akan dihapus secara permanen!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Cancel",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    form.submit();
                }
            });
        });
    });

    const body = document.getElementById('body')
    const form = document.getElementById('delete')

    function hapus(event, url){
        event.preventDefault()
        swal({
            title: "Yakin ingin menghapus?",
            text: "folder ini akan dihapus secara permanen!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ya, hapus!",
            closeOnConfirm: false
            },
            function(){
                form.setAttribute('action', url)
                form.submit()
            });
    }

    function tampil_pesan(){
        const pesan = "{{session('pesan')}}"

        if(pesan.trim() !== ''){
            swal('Good Job', pesan, 'success')
        }
    }

    body.onload = function(){
        tampil_pesan()
    }
</script>
@endsection
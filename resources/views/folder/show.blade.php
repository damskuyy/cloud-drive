@extends('be.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-default">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>{{ $folder->name }}</h2>
                <div>
                    <a href="{{ route('folder.upload', ['parent_id' => $folder->id]) }}" class="btn btn-primary">Upload Folder</a>
                    <a href="{{ route('folder.create', ['parent_id' => $folder->id]) }}" class="btn btn-success">Tambah Folder</a>
                    <a href="{{ route('file.create', ['folder_id' => $folder->id]) }}" class="btn btn-success">Upload File</a>
                </div>
            </div>
            <div class="card-body">
                <h5>Subfolder:</h5>
                <table class="table table-hover table-product" style="width:100%">
                    <thead>
                        <tr align="center">
                            <th>Nama Folder</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($folder->children as $sub)
                        <tr>
                            <td style="text-align: center; vertical-align: middle;">
                                <a href="{{ route('folder.show', $sub->id) }}">
                                    <i class="fa fa-folder"></i> {{ $sub->name }}
                                </a>
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <div class="dropdown d-inline">
                                    <a class="dropdown-toggle icon-burger-mini" href="#" role="button" id="dropdownMenuLink{{ $sub->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink{{ $sub->id }}">
                                        <a class="dropdown-item" href="{{ route('folder.download', $sub) }}">Download</a>
                                        <a class="dropdown-item" href="{{ route('folder.edit', $sub) }}">Ganti Nama</a>
                                        <form action="{{ route('folder.destroy', $sub) }}" method="POST" class="form-hapus" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item btn-hapus">Hapus</button>
                                        </form>
                                        <a class="dropdown-item" href="#" onclick="toggleStar({{ $sub->id }}, this)">
                                            {{ $sub->is_starred ? 'Hapus Bintang' : 'Bintangi' }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center">Tidak ada subfolder.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <h5 class="mt-4">File:</h5>
                <table class="table table-hover table-product" style="width:100%">
                    <thead>
                        <tr align="center">
                            <th>Nama File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($folder->files as $file)
                        <tr>
                            <td style="text-align: center; vertical-align: middle;">
                                <a href="javascript:void(0);" onclick="previewFile('{{ $file->mime_type }}', '{{ asset('storage/'.$file->path) }}', '{{ $file->original_name }}')">
                                    <i class="fa fa-file"></i> {{ $file->original_name }}
                                </a>
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <div class="dropdown d-inline">
                                    <a class="dropdown-toggle icon-burger-mini" href="#" role="button" id="dropdownMenuLinkFile{{ $file->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLinkFile{{ $file->id }}">
                                        <a class="dropdown-item" href="{{ asset('storage/'.$file->path) }}" download>Download</a>
                                        <form action="{{ route('file.destroy', $file->id) }}" method="POST" class="form-hapus" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item btn-hapus">Hapus</button>
                                        </form>
                                        <a class="dropdown-item" href="#" onclick="toggleStarFile({{ $file->id }}, this)">
                                            {{ $file->is_starred ? 'Hapus Bintang' : 'Bintangi' }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center">Tidak ada file.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="previewContent"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewFile(type, url, name) {
        let html = '';
        if(type.startsWith('image/')) {
            html = `<img src="${url}" alt="Preview" style="width:100%;height:auto;object-fit:contain;">`;
        } else if(type.startsWith('video/')) {
            html = `<video src="${url}" controls autoplay style="width:100%;height:70vh;object-fit:contain;background:#000;"></video>`;
        } else if(type.includes('pdf')) {
            html = `<iframe src="${url}" style="width:100%;height:70vh;" frameborder="0"></iframe>`;
        } else {
            html = `<a href="${url}" target="_blank" class="btn btn-primary">Download ${name}</a>`;
        }
        document.getElementById('previewContent').innerHTML = html;
        $('#previewModal').modal('show');
    }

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
                .then(() => location.reload());
            }
        });
    }

    function toggleStarFile(fileId, el) {
        fetch(`/file/${fileId}/star`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                swal('Berhasil', data.is_starred ? 'File dibintangi!' : 'Bintang dihapus!', 'success')
                .then(() => location.reload());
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
                text: "Data ini akan dihapus secara permanen!",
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
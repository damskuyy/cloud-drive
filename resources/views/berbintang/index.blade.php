@extends('be.master')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-default">
                <div class="card-header">
                    <h2>File Berbintang</h2>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-product" style="width:100%">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Ukuran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($files as $file)
                            <tr>
                                <td class="py-0" style="padding:8px;">
                                    @php $fileUrl = Storage::url($file->path); @endphp
                                    <a href="#" onclick="previewFile('{{ $file->mime_type }}', '{{ $fileUrl }}', '{{ $file->original_name }}'); return false;">
                                        @if(Str::startsWith($file->mime_type, 'image/'))
                                            <img src="{{ $fileUrl }}" alt="Foto" style="width:40px;height:40px;object-fit:cover; margin:6px;">
                                        @elseif(Str::startsWith($file->mime_type, 'video/'))
                                            <video width="40" height="40" style="object-fit:cover; margin:2px;">
                                                <source src="{{ $fileUrl }}" type="{{ $file->mime_type }}">
                                            </video>
                                        @else
                                            <img src="{{ fileIcon($file->mime_type) }}" alt="icon" style="width:32px;height:32px; margin:4px;">
                                        @endif
                                    </a>
                                </td>
                                <td>{{ $file->original_name }}</td>
                                <td data-order="{{ $file->size }}">{{ number_format($file->size / 1024 / 1024, 2) }} MB</td>
                                <td>
                                    <div class="dropdown d-inline">
                                        <a class="dropdown-toggle icon-burger-mini" href="#" role="button" id="dropdownMenuLink{{ $file->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{-- <i class="fa fa-ellipsis-v"></i> --}}
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink{{ $file->id }}">
                                            <a class="dropdown-item" href="{{ route('file.download', $file) }}">Download</a>
                                            <a class="dropdown-item" href="{{ route('file.edit', $file) }}">Ganti Nama</a>
                                            <a class="dropdown-item" href="#" onclick="toggleStar({{ $file->id }}, this)">
                                                {{ $file->is_starred ? 'Hapus Bintang' : 'Bintangi' }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada file berbintang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card card-default">
                <div class="card-header">
                    <h2>List Folder</h2>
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
                            @forelse($folders as $folder)
                            <tr>
                                <td>
                                    <a href="{{ route('folder.show', $folder->id) }}">
                                        <i class="fa fa-folder"></i> {{ $folder->name }}
                                    </a>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a class="dropdown-toggle icon-burger-mini" href="#"
                                            role="button" id="dropdownMenuLink{{ $folder->id }}" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right"
                                            aria-labelledby="dropdownMenuLink{{ $folder->id }}">
                                            <a class="dropdown-item" href="#" onclick="toggleStarFolder({{ $folder->id }}, this)">
                                                {{ $folder->is_starred ? 'Hapus Bintang' : 'Bintangi' }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('folder.download', $folder->id) }}">Download</a>
                                            <a class="dropdown-item" href="{{ route('folder.edit', $folder->id) }}">Ganti Nama</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2">Belum ada folder berbintang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- Modal Preview -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen modal-dialog-centered" role="document">
    <div class="modal-content bg-dark">
      <div class="modal-header border-0">
        <h5 class="modal-title text-white" id="previewModalLabel">Preview File</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="font-size:2rem;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body d-flex justify-content-center align-items-center" id="previewContent" style="height:90vh;"></div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
    function previewFile(type, url, name) {
        let html = '';
        const isLocal = location.hostname === "localhost" || location.hostname === "127.0.0.1";
        if(type.startsWith('image/')) {
            html = `<img src="${url}" alt="Preview" style="width:100vw;height:90vh;object-fit:contain;">`;
        } else if(type.startsWith('video/')) {
            html = `<video src="${url}" controls autoplay style="width:100vw;height:90vh;object-fit:contain;background:#000;"></video>`;
        } else if(type.includes('word') || type.includes('powerpoint') || type.includes('excel') || type.includes('spreadsheet')) {
            if(isLocal) {
                swal({
                    title: "Preview Tidak Tersedia",
                    text: "Preview dokumen hanya tersedia jika aplikasi dihosting online.",
                    icon: "warning",
                    button: "OK"
                });
            } else {
                window.open('https://view.officeapps.live.com/op/view.aspx?src=' + encodeURIComponent(window.location.origin + url), '_blank');
            }
            return;
        } else if(type.includes('pdf')) {
            window.open(url, '_blank');
            return;
        } else {
            window.open(url, '_blank');
            return;
        }
        document.getElementById('previewContent').innerHTML = html;
        $('#previewModal').modal('show');
    }

    document.addEventListener('DOMContentLoaded', function() {
        $('#previewModal').on('hide.bs.modal', function () {
            const videos = document.querySelectorAll('#previewContent video');
            videos.forEach(function(video) {
                video.pause();
                video.currentTime = 0;
            });
            document.getElementById('previewContent').innerHTML = '';
        });
    });

    function toggleStar(fileId, el) {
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
                setTimeout(() => location.reload(), 1000)
            }
        });
    }

    function toggleStarFolder(folderId, el) {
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
                swal('Berhasil', data.is_starred ? 'Folder dibintangi!' : 'Bintang dihapus!', 'success')
                // setTimeout(() => location.reload(), 1000)
            }
        });
    }
</script>
@endsection
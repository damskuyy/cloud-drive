@extends('be.master')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-default">
                <div class="card-header">
                    <h2>List File</h2>
                    <a href="{{ route('file.create') }}" class="btn btn-primary">Upload File</a>
                </div>
                <div class="card-body">
                    <table id="productsTable" class="table table-hover table-product" style="width:100%">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Ukuran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        @php
                            function fileIcon($mime) {
                                if(Str::startsWith($mime, 'image/')) return null;
                                if(Str::startsWith($mime, 'video/')) return asset('be/images/icons/video.png');
                                if(Str::contains($mime, 'word')) return asset('be/images/icons/word.png');
                                if(Str::contains($mime, 'zip')) return asset('be/images/icons/zip.png');
                                if(Str::contains($mime, 'pdf')) return asset('be/images/icons/pdf.png');
                                if(Str::contains($mime, 'excel') || Str::contains($mime, 'spreadsheet')) return asset('be/images/icons/excel.png');
                                if(Str::contains($mime, 'powerpoint')) return asset('be/images/icons/ppt.png');
                                return asset('be/images/icons/file.png');
                            }
                        @endphp

                        <tbody>
                            @forelse($files as $file)
                            <tr>
                                <td class="py-0">
                                    @if(Str::startsWith($file->mime_type, 'image/'))
                                        <img src="{{ Storage::url($file->path) }}" alt="Foto" style="width:40px;height:40px;object-fit:cover;">
                                    @elseif(Str::startsWith($file->mime_type, 'video/'))
                                        <video width="40" height="40" style="object-fit:cover;" controls>
                                            <source src="{{ Storage::url($file->path) }}" type="{{ $file->mime_type }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    @else
                                        <img src="{{ fileIcon($file->mime_type) }}" alt="icon" style="width:32px;height:32px;">
                                    @endif
                                </td>
                                <td>{{ $file->original_name }}</td>
                                <td>{{ number_format($file->size / 1024 / 1024, 2) }} MB</td>
                                <td>
                                    <div class="dropdown">
                                        <a class="dropdown-toggle icon-burger-mini" href="#" role="button" id="dropdownMenuLink{{ $file->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></a>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink{{ $file->id }}">
                                            <a class="dropdown-item" href="{{ route('file.download', $file) }}">Download</a>
                                            <a class="dropdown-item" href="{{ route('file.edit', $file) }}">Ganti Nama</a>
                                            <a class="dropdown-item" href="#" onclick="hapus(event, '{{ route('file.destroy', $file) }}')">Hapus</a>
                                            <a class="dropdown-item" href="">Bintangi</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada file.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<form action="" id="delete" method="POST">
    @method('DELETE')
    @csrf 
</form>
    
<script>
    const body = document.getElementById('body')
    const form = document.getElementById('delete')

    function hapus(event, url){
        event.preventDefault()
        swal({
            title: "Yakin ingin menghapus?",
            text: "File ini akan dihapus secara permanen!",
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
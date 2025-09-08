@extends('be.master')
@section('content')
<div class="container-fluid">
    <div class="card card-default">
        <div class="card-header">
            <h2>Daftar User</h2>
            @if(Auth::user()->level == 'admin')
                <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah User</a>
            @endif
        </div>
        <div class="card-body">
            <table class="table table-bordered w-100">
                <thead>
                    <tr align="center">
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr class="text-bold text-dark">
                        <td style="text-align: center;vertical-align: middle;">{{ $loop->iteration }}</td>
                        <td style="text-align: center;vertical-align: middle;">
                            @if($u->avatar)
                                <img src="{{ asset('storage/'.$u->avatar) }}" alt="avatar" class="img-fluid" width="50">
                            @else
                                <img src="{{ asset('be/images/default.jpg') }}" alt="avatar" class="img-fluid" width="50">
                            @endif
                        </td>
                        <td style="vertical-align: middle;">{{ $u->name }}</td>
                        <td style="vertical-align: middle;">{{ $u->email }}</td>
                        <td style="vertical-align: middle;">{{ ucfirst($u->level) }}</td>
                        <td style="text-align: center;vertical-align: middle;">
                            @if(Auth::user()->level == 'admin')
                                <a href="{{ route('users.edit', $u->id) }}" class="mdi mdi-open-in-new"></a>
                                <a href="{{ route('users.destroy', $u) }}" onclick="hapus(event, this)" class="mdi mdi-close text-danger"></a>
                            @elseif(Auth::user()->level == 'user')
                                <a href="{{ route('users.edit', $u->id) }}" class="mdi mdi-open-in-new"></a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<form action="" id="delete" method="POST">
    @method('delete')
    @csrf 
</form>
    
<script>
    const body = document.getElementById('body')
    const form = document.getElementById('delete')

    function hapus(event, el){
        event.preventDefault()
        swal({
            title: "Yakin Ingin Menghapus?",
            text: "User akun ini akan dihapus secara permanen!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ya, hapus!",
            closeOnConfirm: false
            },
            function(){
                form.setAttribute('action', el.getAttribute('href'))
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
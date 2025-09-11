@extends('be.master')
@section('content')
    {{-- <div class="row sticky-welcome-row">
        <div class="col-12">
            <div class="card card-default">
                <div class="card-header welcome-header">
                    <div class="welcome-flex">
                        <h2 class="welcome-title">Selamat Datang di Cloud Storage</h2>
                        <div class="toggle-kanan">
                            <div class="view-toggle-pill">
                                <button type="button" class="view-toggle-btn active" id="listViewBtn" title="List View">
                                    <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><rect x="4" y="6" width="16" height="2" rx="1"/><rect x="4" y="11" width="16" height="2" rx="1"/><rect x="4" y="16" width="16" height="2" rx="1"/></svg>
                                </button>
                                <button type="button" class="view-toggle-btn" id="gridViewBtn" title="Grid View">
                                    <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="row">
        <!-- Frist box -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-default bg-secondary">
            <div class="d-flex p-5">
                <div class="icon-md bg-white rounded-circle mr-3">
                <i class="mdi mdi-file text-secondary"></i>
                </div>
                <div class="text-left">
                <span class="h2 d-block text-white">{{ $fileCount }}</span>
                <p class="text-white">File</p>
                </div>
            </div>
            </div>
        </div>

        <!-- Second box -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-default bg-success">
            <div class="d-flex p-5">
                <div class="icon-md bg-white rounded-circle mr-3">
                <i class="mdi mdi-folder text-success"></i>
                </div>
                <div class="text-left">
                <span class="h2 d-block text-white">{{ $folderCount }}</span>
                <p class="text-white">Folder</p>
                </div>
            </div>
            </div>
        </div>

        <!-- Third box -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-default bg-primary">
            <div class="d-flex p-5">
                <div class="icon-md bg-white rounded-circle mr-3">
                <i class="mdi mdi-star text-primary"></i>
                </div>
                <div class="text-left">
                <span class="h2 d-block text-white">{{ $starCount }}</span>
                <p class="text-white">Berbintang</p>
                </div>
            </div>
            </div>
        </div>

        <!-- Fourth box -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-default bg-info">
            <div class="d-flex p-5">
                <div class="icon-md bg-white rounded-circle mr-3">
                <i class="mdi mdi-account-group text-info"></i>
                </div>
                <div class="text-left">
                <span class="h2 d-block text-white">{{ $userCount }}</span>
                <p class="text-white">Users</p>
                </div>
            </div>
            </div>
        </div>
    </div>
@endsection
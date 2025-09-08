<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function index()
    {
        $folders = Folder::where('user_id', auth()->id())
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        return view('folder.index', compact('folders'));
    }

    public function create()
    {
        $parents = Folder::where('user_id', auth()->id())->get();
        return view('folder.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Folder::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
            // tambahkan field lain jika ada
        ]);

        return redirect()->route('folder.index')->with('success', 'Folder berhasil dibuat!');
    }

    public function edit(Folder $folder)
    {
        return view('folder.edit', compact('folder'));
    }

    public function update(Request $request, Folder $folder)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $folder->update([
            'name' => $request->name
        ]);

        return redirect()->route('folder.index')->with('success', 'Folder berhasil diubah!');
    }

    public function destroy(Folder $folder)
    {
        // Hapus semua file di folder
        foreach ($folder->files as $file) {
            $file->delete();
        }
        // Hapus subfolder rekursif
        foreach ($folder->children as $child) {
            $this->destroy($child);
        }
        $folder->delete();

        return redirect()->route('folder.index')->with('success', 'Folder dan isinya berhasil dihapus!');
    }

    public function show(Folder $folder)
    {
        $folder->load(['children', 'files']);
        return view('folder.show', compact('folder'));
    }

    public function star(Folder $folder)
    {
        $folder->is_starred = !$folder->is_starred;
        $folder->save();
        return response()->json(['success' => true, 'is_starred' => $folder->is_starred]);
    }
    public function download(Folder $folder)
    {
        // Buat zip folder beserta isinya
        $zipFile = storage_path("app/tmp/folder_{$folder->id}.zip");
        $zip = new \ZipArchive;
        if ($zip->open($zipFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            // Tambahkan file-file di folder ke zip
            foreach ($folder->files as $file) {
                $filePath = storage_path('app/' . $file->path);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file->original_name);
                }
            }
            $zip->close();
        } else {
            return back()->with('pesan', 'Gagal membuat zip folder!');
        }
        return response()->download($zipFile)->deleteFileAfterSend(true);
    }

    public function toggleStar(Folder $folder)
    {
        $folder->is_starred = !$folder->is_starred;
        $folder->save();
        return response()->json(['success' => true, 'is_starred' => $folder->is_starred]);
    }
    public function upload()
    {
        return view('folder.upload');
    }

    public function uploadStore(Request $request)
    {
        $request->validate([
            'folders' => 'required',
            'folders.*' => 'file',
        ]);

        $createdFolders = [];

        foreach ($request->file('folders') as $file) {
            // Ambil path relatif (misal: NamaFolder/Aldi.png)
            $relativePath = $file->getClientOriginalName();
            $parts = explode('/', $relativePath);

            // Jika ada subfolder, ambil folder paling atas
            $folderName = count($parts) > 1 ? $parts[0] : 'TanpaNama';

            // Cek/tambah folder utama
            if (!isset($createdFolders[$folderName])) {
                $folder = Folder::firstOrCreate([
                    'name' => $folderName,
                    'user_id' => auth()->id(),
                    'parent_id' => null,
                ]);
                $createdFolders[$folderName] = $folder->id;
            } else {
                $folder = Folder::find($createdFolders[$folderName]);
            }

            // Simpan file ke storage
            $path = $file->store('folders/' . $folder->id);

            // Simpan record file
            \App\Models\File::create([
                'folder_id' => $folder->id,
                'user_id' => auth()->id(),
                'original_name' => end($parts),
                'stored_name' => basename($path),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);
        }

        return redirect()->route('folder.index')->with('success', 'Folder dan file berhasil diupload!');
    }
}

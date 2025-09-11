<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function create(Request $request)
    {
        // Ambil parent_id dari query string jika ada
        $parent_id = $request->query('parent_id');
        return view('folder.create', compact('parent_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $folder = Folder::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
        ]);
        // Redirect ke halaman show parent folder jika ada, jika tidak ke index
        if ($request->parent_id) {
            return redirect()->route('folder.show', $request->parent_id)->with('success', 'Folder berhasil dibuat!');
        }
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
            if ($file->path && Storage::exists($file->path)) {
                Storage::delete($file->path);
            }
            $file->delete();
        }
        // Hapus subfolder rekursif
        foreach ($folder->children as $child) {
            $this->destroy($child);
        }
        $folder->delete();

        return redirect()->route('folder.index')->with('success', 'Folder berhasil dihapus!');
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

        $parentId = $request->parent_id;
        $folderCache = []; // Cache: full path => folder_id

        foreach ($request->file('folders') as $file) {
            $relativePath = $file->getClientOriginalName();
            $parts = explode('/', $relativePath);

            $currentParentId = $parentId;
            $folderId = $parentId;
            $pathKey = $parentId ? $parentId : 'root';

            // Buat struktur folder sesuai path relatif
            if (count($parts) > 1) {
                for ($i = 0; $i < count($parts) - 1; $i++) {
                    $folderName = $parts[$i];
                    $pathKey .= '/' . $folderName;

                    if (isset($folderCache[$pathKey])) {
                        $folderId = $folderCache[$pathKey];
                    } else {
                        $folder = \App\Models\Folder::firstOrCreate([
                            'name' => $folderName,
                            'user_id' => auth()->id(),
                            'parent_id' => $currentParentId,
                        ]);
                        $folderId = $folder->id;
                        $folderCache[$pathKey] = $folderId;
                    }
                    $currentParentId = $folderId;
                }
            }

            // Jika file di root (tanpa folder), dan tidak ada parent, buat folder default "Unggahan Langsung"
            if (!$folderId) {
                if ($parentId) {
                    $folderId = $parentId;
                } else {
                    if (!isset($folderCache['__root'])) {
                        $folder = \App\Models\Folder::firstOrCreate([
                            'name' => 'Unggahan Langsung',
                            'user_id' => auth()->id(),
                            'parent_id' => null,
                        ]);
                        $folderCache['__root'] = $folder->id;
                    }
                    $folderId = $folderCache['__root'];
                }
            }

            $path = $file->store('folders/' . $folderId);

            \App\Models\File::create([
                'folder_id' => $folderId,
                'user_id' => auth()->id(),
                'original_name' => end($parts),
                'stored_name' => basename($path),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);
        }

        // Redirect sesuai parent
        if ($parentId) {
            return redirect()->route('folder.show', $parentId)->with('success', 'Folder dan file berhasil diupload!');
        }
        return redirect()->route('folder.index')->with('success', 'Folder dan file berhasil diupload!');
    }
}

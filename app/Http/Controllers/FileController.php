<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        // Hanya tampilkan file yang TIDAK punya folder (folder_id null)
        $files = File::where('user_id', auth()->id())
            ->whereNull('folder_id')
            ->get();
        return view('file.index', compact('files'));
    }

    // Tambahkan method untuk file di dalam folder (opsional, jika ingin tampilkan file dalam folder di halaman khusus)
    public function indexInFolder($folder_id)
    {
        $files = File::where('user_id', auth()->id())
            ->where('folder_id', $folder_id)
            ->get();
        return view('file.index', compact('files'));
    }

    public function create()
    {
        return view('file.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required',
            'file.*' => 'file',
        ]);

        // Cek apakah upload di dalam folder atau di index file
        $folder_id = $request->folder_id ?? null;

        foreach ($request->file('file') as $file) {
            $path = $folder_id
                ? $file->store('folders/' . $folder_id)
                : $file->store('files');

            File::create([
                'folder_id' => $folder_id,
                'user_id' => auth()->id(),
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => basename($path),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);
        }

        // Redirect ke halaman yang sesuai
        if ($folder_id) {
            return redirect()->route('folder.show', $folder_id)->with('success', 'File berhasil diupload!');
        }
        return redirect()->route('file.index')->with('success', 'File berhasil diupload!');
    }

    public function edit(File $file)
    {
        return view('file.edit', compact('file'));
    }

    public function update(Request $request, File $file)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $file->update([
            'original_name' => $request->name
        ]);

        return redirect()->route('file.index')->with('pesan', 'Nama file berhasil diubah!');
    }

    public function destroy(File $file)
    {
        Storage::delete($file->path);
        $file->delete();
        return redirect()->route('file.index')->with('pesan', 'File berhasil dihapus!');
    }

    public function download(File $file)
    {
        if (!Storage::disk('public')->exists($file->path)) {
            abort(404, 'File tidak ditemukan di storage!');
        }
        return Storage::disk('public')->download($file->path, $file->original_name);
    }

    public function toggleStar(File $file)
    {
        $file->is_starred = !$file->is_starred;
        $file->save();
        return response()->json(['success' => true, 'is_starred' => $file->is_starred]);
    }
}

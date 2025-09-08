<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        $files = File::where('user_id', auth()->id())->get();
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
            'file.*' => 'file'
        ]);

        foreach ($request->file('file') as $uploaded) {
            $path = $uploaded->store('uploads', 'public');

            File::create([
                'user_id' => auth()->id(),
                'original_name' => $uploaded->getClientOriginalName(),
                'stored_name' => basename($path),
                'mime_type' => $uploaded->getMimeType(),
                'size' => $uploaded->getSize(),
                'path' => $path,
            ]);
        }

        return redirect()->route('file.index')->with('pesan', 'File berhasil diupload!');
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

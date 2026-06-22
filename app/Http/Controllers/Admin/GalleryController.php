<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries  = Gallery::latest()->paginate(12);
        $categories = ['Hair Treatment', 'Hair Coloring', 'Nail Art', 'Makeup', 'Facial'];
        return view('admin.galleries.index', compact('galleries', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image'    => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'category' => 'required|string',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'image'    => $path,
            'category' => $request->category,
        ]);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil diupload!');
    }

    public function edit(Gallery $gallery)
    {
        $categories = ['Hair Treatment', 'Hair Coloring', 'Nail Art', 'Makeup', 'Facial'];
        return view('admin.galleries.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($gallery->image);
            $gallery->image = $request->file('image')->store('gallery', 'public');
        }
        $gallery->category = $request->category;
        $gallery->save();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil dihapus!');
    }
}

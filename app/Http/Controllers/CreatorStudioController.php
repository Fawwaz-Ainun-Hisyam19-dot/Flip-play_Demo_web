<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreatorStudioController extends Controller
{
    /**
     * Menampilkan daftar konten pada Creator Studio (khusus role creator).
     */
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->query('title') . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->query('type'));
        }

        $mediaList = $query->latest()->paginate(10);

        return MediaResource::collection($mediaList);
    }

    /**
     * Membuat konten media baru di Creator Studio lengkap dengan upload thumbnail ke disk public.
     */
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();
        $data['creator_id'] = auth('api')->id();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Konten berhasil dibuat di Creator Studio.',
            'data'    => new MediaResource($media),
        ], 201);
    }

    /**
     * Menampilkan detail satu konten di Creator Studio.
     */
    public function show(Media $medium)
    {
        return response()->json([
            'status' => 'success',
            'data'   => new MediaResource($medium->load('users')),
        ], 200);
    }

    /**
     * Memperbarui konten di Creator Studio (termasuk mengganti thumbnail jika diunggah).
     */
    public function update(StoreMediaRequest $request, Media $medium)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($medium->thumbnail && Storage::disk('public')->exists($medium->thumbnail)) {
                Storage::disk('public')->delete($medium->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $medium->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Konten berhasil diperbarui di Creator Studio.',
            'data'    => new MediaResource($medium),
        ], 200);
    }

    /**
     * Endpoint khusus untuk mengunggah / memperbarui thumbnail konten via POST form-data.
     */
    public function uploadThumbnail(Request $request, Media $medium)
    {
        $request->validate([
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'thumbnail.required' => 'File thumbnail wajib diunggah.',
            'thumbnail.image'    => 'File harus berupa gambar.',
            'thumbnail.mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'thumbnail.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($medium->thumbnail && Storage::disk('public')->exists($medium->thumbnail)) {
            Storage::disk('public')->delete($medium->thumbnail);
        }

        $path = $request->file('thumbnail')->store('thumbnails', 'public');
        $medium->update(['thumbnail' => $path]);

        return response()->json([
            'status'        => 'success',
            'message'       => 'Thumbnail berhasil diunggah.',
            'thumbnail'     => $path,
            'thumbnail_url' => asset('storage/' . $path),
            'data'          => new MediaResource($medium),
        ], 200);
    }

    /**
     * Menghapus konten di Creator Studio beserta file thumbnail-nya di disk public.
     */
    public function destroy(Media $medium)
    {
        $title = $medium->title;

        if ($medium->thumbnail && Storage::disk('public')->exists($medium->thumbnail)) {
            Storage::disk('public')->delete($medium->thumbnail);
        }

        $medium->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Konten '{$title}' berhasil dihapus dari Creator Studio.",
        ], 200);
    }
}

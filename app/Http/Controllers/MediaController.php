<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Menampilkan daftar media dengan fitur pencarian judul dan filter tipe (anime/manga).
     */
    public function index(Request $request)
    {
        $query = Media::query();

        // Fitur pencarian berdasarkan judul (query search)
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->query('title') . '%');
        } elseif ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->query('q') . '%');
        }

        // Fitur filter berdasarkan tipe media (anime / manga)
        if ($request->filled('type')) {
            $query->where('type', $request->query('type'));
        }

        // Fitur filter genre
        if ($request->filled('genre')) {
            $query->where('genre', 'like', '%' . $request->query('genre') . '%');
        }

        // Eager load relasi users jika diminta via query param with_users=1
        if ($request->boolean('with_users')) {
            $query->with('users');
        }

        $mediaList = $query->latest()->paginate(10);

        return MediaResource::collection($mediaList);
    }

    /**
     * Menyimpan media baru ke dalam katalog FlipPlay (mendukung upload thumbnail).
     */
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();
        if (auth('api')->check()) {
            $data['creator_id'] = auth('api')->id();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu media beserta pengguna yang memasukkannya ke koleksi.
     */
    public function show(Media $medium)
    {
        // Eager load users yang mengoleksi media ini
        return new MediaResource($medium->load('users'));
    }

    /**
     * Memperbarui informasi media.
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

        return new MediaResource($medium);
    }

    /**
     * Menghapus media dari katalog FlipPlay.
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
            'message' => "Media '{$title}' berhasil dihapus dari sistem FlipPlay.",
        ], 200);
    }
}

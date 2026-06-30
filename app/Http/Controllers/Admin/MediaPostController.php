<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaPostController extends Controller
{
    public function index(): View
    {
        $mediaPosts = MediaPost::orderByDesc('published_at')->get();

        return view('admin.media-posts.index', compact('mediaPosts'));
    }

    public function create(): View
    {
        return view('admin.media-posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:media_posts,slug'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'type' => ['required', 'in:news,article,press_release,gallery'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('media-posts', 'public');
        }

        if ($request->boolean('is_published') && ! $data['published_at']) {
            $data['published_at'] = now();
        }

        MediaPost::create($data);

        return redirect()->route('admin.media-posts.index')
            ->with('success', 'Media post berhasil ditambahkan.');
    }

    public function edit(MediaPost $mediaPost): View
    {
        return view('admin.media-posts.edit', compact('mediaPost'));
    }

    public function update(Request $request, MediaPost $mediaPost): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:media_posts,slug,'.$mediaPost->id],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'type' => ['required', 'in:news,article,press_release,gallery'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($mediaPost->thumbnail_path) {
                Storage::disk('public')->delete($mediaPost->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')->store('media-posts', 'public');
        }

        if ($request->boolean('is_published') && ! $data['published_at']) {
            $data['published_at'] = now();
        }

        $mediaPost->update($data);

        return redirect()->route('admin.media-posts.index')
            ->with('success', 'Media post berhasil diperbarui.');
    }

    public function destroy(MediaPost $mediaPost): RedirectResponse
    {
        if ($mediaPost->thumbnail_path) {
            Storage::disk('public')->delete($mediaPost->thumbnail_path);
        }

        $mediaPost->delete();

        return redirect()->route('admin.media-posts.index')
            ->with('success', 'Media post berhasil dihapus.');
    }
}

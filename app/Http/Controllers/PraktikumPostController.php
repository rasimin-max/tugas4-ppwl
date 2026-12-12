<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PraktikumPostController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Post::class);

        return view('praktikum.auth.posts', [
            'posts' => Post::with('author')->latest()->paginate(15),
        ]);
    }

    public function show(Post $post)
    {
        Gate::authorize('view', $post);

        return view('praktikum.auth.post', compact('post'));
    }

    public function create()
    {
        Gate::authorize('create', Post::class);

        return view('praktikum.auth.form', ['post' => new Post]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Post::class);

        $post = new Post($this->validated($request));
        $post->author()->associate($request->user());
        $post->save();

        return to_route('praktikum.auth.posts.show', $post)
            ->with('status', 'Pengumuman dibuat.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        return view('praktikum.auth.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);
        $post->update($this->validated($request));

        return to_route('praktikum.auth.posts.show', $post)
            ->with('status', 'Pengumuman diperbarui.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return to_route('praktikum.auth.posts.index')
            ->with('status', 'Pengumuman dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);
    }
}

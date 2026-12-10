<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class BlogController extends Controller
{
    // Public: Display all published blogs
    public function index()
    {
        $blogs = Blog::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->orderBy('sort_order')
            ->paginate(9);
        return view('blog.index', compact('blogs'));
    }

    // Public: Display single blog post
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
        $relatedBlogs = Blog::where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->where('category', $blog->category)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        return view('blog.show', compact('blog', 'relatedBlogs'));
    }

    // Admin: Index with search and filtering
    public function adminIndex(Request $request)
    {
        $query = Blog::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('excerpt', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'title':
                $query->orderBy('title');
                break;
            case 'oldest':
                $query->orderBy('published_at')->orderBy('sort_order');
                break;
            default:
                $query->orderBy('published_at', 'desc')->orderBy('sort_order');
                $sort = 'newest';
        }

        $blogs = $query->paginate(10)->appends($request->query());

        if ($request->ajax()) {
            return view('admin.blogs.partials.table', compact('blogs'))->render();
        }

        return view('admin.blogs.index', compact('blogs', 'sort'));
    }

    // Admin: Create form
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Admin: Store new blog
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(5120)],
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'sort_order' => 'integer',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['slug'] = $this->uniqueSlug($validated['slug']);
        $validated['is_published'] = $request->has('is_published');
        $validated['published_at'] = $validated['is_published'] ? ($validated['published_at'] ?? now()) : null;
        $validated['image'] = $request->hasFile('image')
            ? $request->file('image')->store('images/blogs', 'public')
            : null;

        Blog::create($validated);

        return redirect()->route('admin.blogs')->with('success', 'Blog post created successfully.');
    }

    // Admin: Show single blog
    public function adminShow($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.show', compact('blog'));
    }

    // Admin: Edit form
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    // Admin: Update blog
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(5120)],
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'sort_order' => 'integer',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['slug'] = $this->uniqueSlug($validated['slug'], $blog->id);
        $validated['is_published'] = $request->has('is_published');
        $validated['published_at'] = $validated['is_published'] ? ($validated['published_at'] ?? now()) : null;
        $previousImage = $blog->image;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('images/blogs', 'public');
            $validated['image'] = $newImage;
        } else {
            unset($validated['image']);
        }

        $blog->update($validated);

        if (isset($newImage) && $previousImage && !Str::startsWith($previousImage, ['http://', 'https://'])) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.blogs')->with('success', 'Blog post updated successfully.');
    }

    // Admin: Delete blog
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Blog post deleted successfully.']);
        }

        return redirect()->route('admin.blogs')->with('success', 'Blog post deleted successfully.');
    }

    // Admin: Toggle publish status
    public function togglePublish($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->is_published = !$blog->is_published;
        $blog->published_at = $blog->is_published ? ($blog->published_at ?? now()) : null;
        $blog->save();
        return response()->json([
            'success' => true,
            'message' => 'Blog post ' . ($blog->is_published ? 'published' : 'unpublished') . ' successfully.',
            'is_published' => $blog->is_published,
        ]);
    }

    private function uniqueSlug($baseSlug, $ignoreId = null)
    {
        $slug = $baseSlug;
        $suffix = 2;

        while (Blog::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        return $slug;
    }
}

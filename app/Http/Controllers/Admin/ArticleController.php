<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return redirect()->route('admin.articles.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'promo_code' => 'nullable|string|max:50',
            'promo_discount_percent' => 'nullable|integer|min:1|max:100',
            'promo_max_uses' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'publish_from' => 'required|date',
            'publish_to' => 'required|date|after_or_equal:publish_from',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        // Calculate status from dates
        $now = now()->toDateString();
        $publishFrom = $validated['publish_from'];
        $publishTo = $validated['publish_to'];

        if ($now < $publishFrom) {
            $status = 'coming_soon';
        } elseif ($now >= $publishFrom && $now <= $publishTo) {
            $status = 'published';
        } else {
            $status = 'draft';
        }

        Article::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'content' => $validated['content'],
            'image' => $imagePath,
            'promo_code' => $validated['promo_code'] ? strtoupper($validated['promo_code']) : null,
            'promo_discount_percent' => $validated['promo_discount_percent'] ?: null,
            'promo_max_uses' => $validated['promo_max_uses'] ?: null,
            'is_active' => true,
            'is_featured' => $request->has('is_featured'),
            'status' => $status,
            'publish_from' => $publishFrom,
            'publish_to' => $publishTo,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully!');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'promo_code' => 'nullable|string|max:50',
            'promo_discount_percent' => 'nullable|integer|min:1|max:100',
            'promo_max_uses' => 'nullable|integer|min:1',
            'publish_from' => 'required|date',
            'publish_to' => 'required|date|after_or_equal:publish_from',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $article->image = $request->file('image')->store('articles', 'public');
        }

        // Calculate status from dates
        $now = now()->toDateString();
        $publishFrom = $validated['publish_from'];
        $publishTo = $validated['publish_to'];

        if ($now < $publishFrom) {
            $status = 'coming_soon';
        } elseif ($now >= $publishFrom && $now <= $publishTo) {
            $status = 'published';
        } else {
            $status = 'draft';
        }

        $article->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'promo_code' => $validated['promo_code'] ? strtoupper($validated['promo_code']) : null,
            'promo_discount_percent' => $validated['promo_discount_percent'] ?: null,
            'promo_max_uses' => $validated['promo_max_uses'] ?: null,
            'is_featured' => $request->has('is_featured'),
            'status' => $status,
            'publish_from' => $publishFrom,
            'publish_to' => $publishTo,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully!');
    }

    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Article deleted successfully!');
    }

    public function toggleFeatured(Article $article)
    {
        $article->update(['is_featured' => !$article->is_featured]);
        return back()->with('success', 'Article visibility toggled.');
    }
}

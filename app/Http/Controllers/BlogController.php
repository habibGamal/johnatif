<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Locale is now handled by middleware
        $locale = app()->getLocale();

        $blogPosts = BlogPost::active()
            ->ordered()
            ->get()
            ->map(function ($item) use ($locale) {
                return [
                    'id' => $item->id,
                    'title' => $item->getTranslation('title', $locale, false) ?: $item->getTranslation('title', 'en', false),
                    'description' => $item->getTranslation('description', $locale, false) ?: $item->getTranslation('description', 'en', false),
                    'content' => $item->getTranslation('content', $locale, false) ?: $item->getTranslation('content', 'en', false),
                    'category' => $item->getTranslation('category', $locale, false) ?: $item->getTranslation('category', 'en', false),
                    'image' => $item->image,
                    'tags' => $item->tags ?? [],
                    'results' => $item->getTranslation('results', $locale, false) ?: $item->getTranslation('results', 'en', false),
                    'is_featured' => $item->is_featured,
                ];
            });

        $featuredItems = $blogPosts->where('is_featured', true);

        return Inertia::render('Blog', [
            'blogPosts' => $blogPosts,
            'featuredItems' => $featuredItems,
        ]);
    }

    public function show(BlogPost $blogPost, Request $request)
    {
        // Locale is now handled by middleware
        $locale = app()->getLocale();

        $item = [
            'id' => $blogPost->id,
            'title' => $blogPost->getTranslation('title', $locale, false) ?: $blogPost->getTranslation('title', 'en', false),
            'description' => $blogPost->getTranslation('description', $locale, false) ?: $blogPost->getTranslation('description', 'en', false),
            'content' => $blogPost->getTranslation('content', $locale, false) ?: $blogPost->getTranslation('content', 'en', false),
            'category' => $blogPost->getTranslation('category', $locale, false) ?: $blogPost->getTranslation('category', 'en', false),
            'image' => $blogPost->image,
            'tags' => $blogPost->tags ?? [],
            'results' => $blogPost->getTranslation('results', $locale, false) ?: $blogPost->getTranslation('results', 'en', false),
            'is_featured' => $blogPost->is_featured,
            'created_at' => $blogPost->created_at,
            'updated_at' => $blogPost->updated_at,
        ];

        return Inertia::render('BlogPost', [
            'blogPost' => $item,
        ]);
    }
}

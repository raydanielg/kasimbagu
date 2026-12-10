@extends('layouts.app')

@section('title', 'Blog & Insights | Kasimbagu Consultancy Agency')
@section('description', 'Practical insights, company updates, travel stories, and expert guidance from Kasimbagu Consultancy Agency.')
@section('og_title', 'Blog & Insights | Kasimbagu Consultancy Agency')
@section('og_description', 'Read practical business, legal, consultancy, and travel insights from Kasimbagu.')

@section('content')
<style>
    .blog-index { background:#f5f7fb; }
    .blog-hero {
        background:
            radial-gradient(ellipse at 78% 5%, rgba(245,158,11,.2), transparent 35%),
            linear-gradient(125deg,#061c3b 0%,#073c78 58%,#075985 100%);
        color:#fff;
    }
    .blog-card {
        overflow:hidden; height:100%; background:#fff; border:1px solid #e5eaf1;
        border-radius:18px; box-shadow:0 8px 26px rgba(15,37,67,.06);
        transition:transform .25s ease, box-shadow .25s ease;
    }
    .blog-card:hover { transform:translateY(-5px); box-shadow:0 18px 42px rgba(15,37,67,.13); }
    .blog-card-image { width:100%; height:230px; object-fit:cover; }
    .blog-category {
        color:#075985; background:#e0f2fe; border:1px solid #bae6fd;
        font-size:.72rem; letter-spacing:.06em; text-transform:uppercase;
    }
    .blog-title { color:#10233f; line-height:1.25; }
    .blog-read-more { color:#075985; }
    .blog-read-more:hover { color:#b77906; }
    .blog-pagination nav { display:flex; justify-content:center; }
    @media(max-width:575.98px) {
        .blog-hero { text-align:center; }
        .blog-card-image { height:205px; }
    }
</style>

<div class="blog-index">
    <section class="blog-hero py-5">
        <div class="container py-lg-4">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fde68a;letter-spacing:.1em;">KASIMBAGU JOURNAL</span>
                    <h1 class="display-3 fw-bold mb-3">Ideas for better <span style="color:#fbbf24;">business and travel.</span></h1>
                    <p class="lead mb-0" style="max-width:690px;color:#dbeafe;">Useful guidance, company updates, and stories from our consultancy and travel teams.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);">
                        <i class="bi bi-journal-richtext" style="color:#fbbf24;"></i>
                        <span class="small text-white">{{ $blogs->total() }} published {{ Str::plural('article', $blogs->total()) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-lg-3">
            <div class="row g-4">
                @forelse($blogs as $blog)
                <div class="col-lg-4 col-md-6">
                    <article class="blog-card">
                        <a href="{{ route('blog.show', $blog->slug) }}" class="d-block">
                            <img src="{{ $blog->image_url ?? asset('images/blog-placeholder.svg') }}" alt="{{ $blog->title }}" class="blog-card-image" loading="lazy">
                        </a>
                        <div class="p-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge blog-category rounded-pill px-3 py-2">{{ $blog->category }}</span>
                                <small class="text-secondary">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : '' }}</small>
                            </div>
                            <h2 class="h4 fw-bold blog-title mb-3">{{ $blog->title }}</h2>
                            <p class="text-secondary mb-4" style="line-height:1.7;">{{ Str::limit($blog->excerpt, 145) }}</p>
                            <a href="{{ route('blog.show', $blog->slug) }}" class="blog-read-more fw-bold text-decoration-none">
                                Read article <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center rounded-4 p-5 bg-white border">
                        <i class="bi bi-journal-x text-secondary" style="font-size:3rem;"></i>
                        <h2 class="h4 mt-3">No articles published yet</h2>
                        <p class="text-secondary mb-0">Please check back soon for the latest insights from Kasimbagu.</p>
                    </div>
                </div>
                @endforelse
            </div>

            @if($blogs->hasPages())
            <div class="blog-pagination mt-5">{{ $blogs->links('pagination::bootstrap-4') }}</div>
            @endif
        </div>
    </section>
</div>
@endsection

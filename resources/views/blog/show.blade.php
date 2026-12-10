@extends('layouts.app')

@section('title', $blog->title . ' | Kasimbagu Consultancy Agency')
@section('description', Str::limit(strip_tags($blog->excerpt), 155))
@section('og_title', $blog->title)
@section('og_description', Str::limit(strip_tags($blog->excerpt), 155))
@section('og_image', $blog->image_url ?? asset('images/blog-placeholder.svg'))

@section('content')
<style>
    .blog-show { background:#f5f7fb; }
    .blog-article-hero {
        background:
            radial-gradient(ellipse at 80% 0%,rgba(245,158,11,.18),transparent 35%),
            linear-gradient(125deg,#061c3b 0%,#073c78 60%,#075985 100%);
        color:#fff;
    }
    .blog-article-image { width:100%; max-height:510px; object-fit:cover; border-radius:20px; }
    .blog-article-content {
        color:#334155; font-size:1.08rem; line-height:1.9; overflow-wrap:anywhere;
    }
    .blog-article-content p { margin-bottom:1.4rem; }
    .blog-article-content h2,.blog-article-content h3,.blog-article-content h4 {
        color:#10233f; margin:2rem 0 1rem; font-weight:700;
    }
    .blog-article-content ul,.blog-article-content ol { margin-bottom:1.5rem; }
    .blog-related-card {
        display:block; height:100%; color:inherit; text-decoration:none; background:#fff;
        border:1px solid #e5eaf1; border-radius:16px; overflow:hidden;
        box-shadow:0 8px 24px rgba(15,37,67,.05); transition:transform .25s ease,box-shadow .25s ease;
    }
    .blog-related-card:hover { color:inherit; transform:translateY(-4px); box-shadow:0 16px 35px rgba(15,37,67,.12); }
    .blog-related-image { height:150px; width:100%; object-fit:cover; }
    .blog-related-placeholder {
        height:150px; display:flex; align-items:center; justify-content:center;
        color:#bfdbfe; background:linear-gradient(135deg,#0b2e59,#075985);
    }
    .blog-category {
        color:#075985; background:#e0f2fe; border:1px solid #bae6fd;
        font-size:.72rem; letter-spacing:.06em; text-transform:uppercase;
    }
</style>

<div class="blog-show">
    <section class="blog-article-hero py-5">
        <div class="container py-lg-4">
            <a href="{{ route('blog.index') }}" class="text-decoration-none small fw-semibold" style="color:#bfdbfe;">
                <i class="bi bi-arrow-left me-2"></i>All insights
            </a>
            <div class="mt-4" style="max-width:900px;">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fde68a;">{{ $blog->category }}</span>
                <h1 class="display-4 fw-bold mb-3">{{ $blog->title }}</h1>
                <div class="d-flex flex-wrap gap-3 small" style="color:#dbeafe;">
                    @if($blog->published_at)
                    <span><i class="bi bi-calendar3 me-2" style="color:#fbbf24;"></i>{{ $blog->published_at->format('F d, Y') }}</span>
                    @endif
                    @if($blog->author)
                    <span><i class="bi bi-person me-2" style="color:#fbbf24;"></i>{{ $blog->author }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-lg-3">
            <div class="row g-5">
                <article class="col-lg-8">
                    <img src="{{ $blog->image_url ?? asset('images/blog-placeholder.svg') }}" alt="{{ $blog->title }}" class="blog-article-image mb-4">

                    @if($blog->excerpt)
                    <div class="p-4 p-md-5 rounded-4 mb-4" style="background:#eaf3fc;border-left:4px solid #075985;">
                        <p class="mb-0 fs-5 text-secondary">{{ $blog->excerpt }}</p>
                    </div>
                    @endif

                    <div class="blog-article-content">{!! nl2br(e($blog->content)) !!}</div>

                    <div class="mt-5 pt-4 border-top">
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-primary rounded-0 px-4">
                            <i class="bi bi-arrow-left me-2"></i>Back to all insights
                        </a>
                    </div>
                </article>

                <aside class="col-lg-4">
                    <div class="p-4 rounded-4 mb-4 text-white" style="background:linear-gradient(140deg,#073c78,#061c3b);">
                        <span class="small text-uppercase fw-bold" style="letter-spacing:.1em;color:#fbbf24;">Need expert support?</span>
                        <h2 class="h4 fw-bold mt-2">Put these insights into action.</h2>
                        <p class="small mb-4" style="color:#dbeafe;line-height:1.7;">Talk to our team about consultancy, legal, business, or travel support.</p>
                        <a href="{{ route('contact') }}?service={{ urlencode($blog->category . ' consultation') }}" class="btn btn-warning rounded-0 fw-bold w-100">Contact our team <i class="bi bi-arrow-right ms-2"></i></a>
                    </div>

                    @if($relatedBlogs->count() > 0)
                    <h2 class="h5 fw-bold mb-3" style="color:#10233f;">Related insights</h2>
                    <div class="row g-3">
                        @foreach($relatedBlogs as $related)
                        <div class="col-12">
                            <a href="{{ route('blog.show', $related->slug) }}" class="blog-related-card">
                                <img src="{{ $related->image_url ?? asset('images/blog-placeholder.svg') }}" alt="{{ $related->title }}" class="blog-related-image" loading="lazy">
                                <div class="p-3">
                                    <span class="badge blog-category rounded-pill px-3 py-2">{{ $related->category }}</span>
                                    <h3 class="h6 fw-bold mt-3 mb-2">{{ $related->title }}</h3>
                                    <small class="text-secondary">{{ $related->published_at ? $related->published_at->format('M d, Y') : '' }}</small>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
</div>
@endsection

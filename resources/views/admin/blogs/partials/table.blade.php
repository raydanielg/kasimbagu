<div class="table-responsive">
    <table class="table table-hover admin-data-table mb-0">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Category</th>
                <th scope="col">Author</th>
                <th scope="col">Status</th>
                <th scope="col">Published</th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
            <tr data-blog-row="{{ $blog->id }}">
                <td>
                    <div class="fw-bold">{{ $blog->title }}</div>
                    <div class="text-secondary small">{{ Str::limit($blog->excerpt, 50) }}</div>
                </td>
                <td>
                    <span class="badge badge-info">{{ $blog->category }}</span>
                </td>
                <td>{{ $blog->author ?? '-' }}</td>
                <td class="blog-status-cell">
                    @if($blog->is_published)
                        <span class="badge badge-success admin-published-badge">Published</span>
                    @else
                        <span class="badge badge-warning admin-published-badge">Draft</span>
                    @endif
                </td>
                <td>
                    <small class="text-secondary">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : '-' }}</small>
                </td>
                <td class="text-right">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Actions for {{ $blog->title }}">
                        <a href="{{ route('admin.blogs.show', $blog->id) }}" class="btn btn-outline-secondary" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-outline-primary" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <button type="button" data-publish-url="{{ route('admin.blogs.toggle', $blog->id) }}" data-publish-label="{{ $blog->is_published ? 'Unpublish' : 'Publish' }}" data-item-status data-is-published="{{ $blog->is_published ? '1' : '0' }}" class="btn btn-outline-{{ $blog->is_published ? 'warning' : 'success' }} admin-publish-toggle" title="{{ $blog->is_published ? 'Unpublish' : 'Publish' }}" aria-label="{{ $blog->is_published ? 'Unpublish' : 'Publish' }} {{ $blog->title }}" data-item-type="blog post">
                            <i class="fas fa-{{ $blog->is_published ? 'eye-slash' : 'check' }}"></i>
                        </button>
                        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete blog post?" data-confirm-text="This blog post will be permanently removed." data-confirm-button="Delete post" data-record-label="blog post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" title="Delete" aria-label="Delete {{ $blog->title }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <div class="text-secondary">
                        <i class="bi bi-journal-x display-4 d-block mb-2"></i>
                        <p>No blog posts found</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($blogs->hasPages())
<div class="card-footer clearfix">
    {{ $blogs->links('pagination::bootstrap-4') }}
</div>
@endif

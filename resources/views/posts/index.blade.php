@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">DFK — Task Posts & Comments</h2>
        <p class="text-muted">Share your thoughts, comment, and connect with others.</p>
    </div>

    {{-- Create new post --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form id="postForm" enctype="multipart/form-data">
                @csrf
                <textarea name="body" class="form-control mb-3" rows="3" placeholder="What's on your mind?" required></textarea>
                <div class="d-flex align-items-center gap-3">
                    <input type="file" name="attachment" class="form-control w-50" accept="image/*">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Post
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Posts list --}}
    <div id="postsList">
        @foreach($posts as $post)
            <div class="card shadow-sm mb-4 border-0" id="post-{{ $post->id }}">
                <div class="card-body">
                    <h5 class="fw-semibold">{{ $post->user->name }}</h5>
                    <p>{{ $post->body }}</p>

                    @if($post->attachment)
                        <img src="{{ asset('storage/'.$post->attachment) }}" class="img-fluid rounded border mb-3" style="max-height: 350px; object-fit: cover;">
                    @endif

                    <div class="comments bg-light p-3 rounded">
                        {{-- New comment --}}
                        <form class="commentForm mb-3" data-post="{{ $post->id }}">
                            @csrf
                            <div class="d-flex gap-2">
                                <input type="text" name="body" class="form-control" placeholder="Write a comment..." required>
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-chat-dots"></i> Comment
                                </button>
                            </div>
                        </form>

                        {{-- Existing comments --}}
                        <div class="comment-list">
                            @foreach($post->comments as $c)
                                <div id="comment-{{ $c->id }}" class="mb-2">
                                    <strong>{{ $c->user->name }}</strong>: {{ $c->body }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

   
    <div class="page mt-4 d-flex justify-content-center">
        {{ $posts->onEachSide(1)->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    // Create Post
    $('#postForm').on('submit', function (e) {
        e.preventDefault();
        let fd = new FormData(this);

        $.ajax({
            url: "{{ route('posts.store') }}",
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    $('#postsList').prepend(renderPost(res.post));
                    $('#postForm')[0].reset();
                }
            },
            error: function () {
                alert('Failed to create post.');
            }
        });
    });

    // Comment Create
    $(document).on('submit', '.commentForm', function (e) {
        e.preventDefault();
        let form = $(this);
        let postId = form.data('post');
        let input = form.find('input[name="body"]');
        let commentText = input.val().trim();
        if (!commentText) return;

        $.ajax({
            url: `/posts/${postId}/comments`,
            method: 'POST',
            data: form.serialize(),
            success: function (res) {
                if (res.success) {
                    let html = `<div id="comment-${res.comment.id}" class="mb-2"><b>${res.comment.user.name}</b>: ${res.comment.body}</div>`;
                    form.closest('.comments').find('.comment-list').append(html);
                    input.val('');
                }
            },
            error: function () {
                alert('Server error. Try again.');
            }
        });
    });

    // Render New Post
    function renderPost(p) {
        let img = p.attachment ? `<img src="/storage/${p.attachment}" class="img-fluid rounded border mt-2" style="max-height: 350px; object-fit: cover;">` : '';
        return `
            <div class="card shadow-sm mb-4 border-0" id="post-${p.id}">
                <div class="card-body">
                    <h5 class="fw-semibold">${p.user.name}</h5>
                    <p>${p.body}</p>
                    ${img}
                    <div class="comments bg-light p-3 rounded mt-3">
                        <form class="commentForm mb-3" data-post="${p.i d}">
                            @csrf
                            <div class="d-flex gap-2">
                                <input type="text" name="body" class="form-control" placeholder="Write a comment..." required>
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-chat-dots"></i> Comment
                                </button>
                            </div>
                        </form>
                        <div class="comment-list mt-2"></div>
                    </div>
                </div>
            </div>`;
    }
});
</script>
@endpush

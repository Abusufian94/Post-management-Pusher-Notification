@extends('layouts.app')

@section('title', $post->title)

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.1.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Post Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h2 class="fw-bold mb-2">{{ $post->title }}</h2>
                    <p class="text-muted mb-4">
                        By {{ $post->author->name ?? 'Unknown' }} • {{ $post->created_at->diffForHumans() }}
                    </p>

                    <p class="text-secondary" style="white-space: pre-line;">
                        {{ $post->content }}
                    </p>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Comments ({{ $post->comments->count() }})</h5>
                </div>

                <div class="card-body">
                    @forelse ($post->comments as $comment)
                        <div class="mb-3 border-bottom pb-2 comment-wrapper">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <strong>{{ $comment->user->name ?? 'Anonymous' }}</strong>
                                    <small class="text-muted">• {{ $comment->created_at->diffForHumans() }}</small>
                                    <p class="mb-0 text-secondary comment-body" id="comment_{{$comment->id}}">{{ $comment->body }}</p>
                                </div>

                                @auth
                                    @can('update', $comment)
                                        <div class="btn-group btn-group-sm ms-3 mb-3" role="group">
                                                <i class="fas fa-edit  rounded me-3 edit-comment-btn" data-comment-id="{{$comment->id}}" ></i>
                                                
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Delete this comment?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-link text-danger p-0 m-0 border-0" type="submit">
                                                    <i class="fas fa-trash" type="submit"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                @endauth
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No comments yet. Be the first to comment!</p>
                    @endforelse

                </div>

                @auth
                <div class="card-footer bg-white">
                    <form action="{{ route('comments.store', $post->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="body" class="form-control" rows="3" placeholder="Write a comment..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Post Comment</button>
                    </form>
                </div>
                @else
                <div class="card-footer text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none">Log in to comment</a>
                </div>
                @endauth
            </div>

        </div>
    </div>
</div>




<!-- Edit Comment Modal -->
<div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="comment-form" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="commentModalLabel">Edit Comment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="comment-id">
            <div class="mb-3">
                <label for="comment-body" class="form-label">Content</label>
                <textarea id="comment-body" class="form-control" rows="4" placeholder="Edit your comment"></textarea>
            </div>
            <div id="comment-errors" class="text-danger"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="comment-save-btn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>




@endsection



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Template URL for comments.update route, with placeholder

    const $commentModal   = $('#commentModal');
    const bsCommentModal  = new bootstrap.Modal($commentModal[0]);
    const $commentForm    = $('#comment-form');
    const $commentIdInput = $('#comment-id');
    const $commentBody    = $('#comment-body');
    const $commentErrors  = $('#comment-errors');

    // Setup global AJAX CSRF header
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    });

    // When user clicks Edit on a comment
    $(document).on('click', '.edit-comment-btn', function () {
         const $btn = $(this);
         const commentId = $btn.data('comment-id');
      

         const $commentWrapper = $btn.closest('.comment-wrapper');
         const currentBody = $commentWrapper.find('.comment-body').text().trim();

         $commentIdInput.val(commentId);
         $commentBody.val(currentBody);
         $commentErrors.text('');

        bsCommentModal.show();
    });

    // Submit AJAX update
    $commentForm.on('submit', function (e) {
        e.preventDefault();
        $commentErrors.text('');

        const id   = $commentIdInput.val();
        const body = $commentBody.val().trim();

        if (!body) {
            $commentErrors.text('Comment cannot be empty.');
            return;
        }
        const updateUrlTemplate = "{{ route('comments.update', ':id') }}";

        const url = updateUrlTemplate.replace(':id', id);

        $.ajax({
            url: url,
            type: 'PUT',              // method spoofing to PUT
            data: {
                _method: 'PUT',
                body: body
            }
        })
        .done(function (response) {
            // Update the text on the page
            const $commentWrapper = $('.edit-comment-btn[data-comment-id="' + id + '"]').closest('.mb-3');
            $commentWrapper.find('.comment-body').text(body);
                toastr.success(response.message || 'Comment updated successfully.');
                $("#comment_"+id).text(response.comment.body);
                bsCommentModal.hide();
        
        })
        .fail(function (jqXHR) {
            if (jqXHR.status === 422 && jqXHR.responseJSON) {
                const errors = jqXHR.responseJSON.errors || {};
                const msg = Object.values(errors).flat().join(' ');
                $commentErrors.text(msg);
            } else {
                const err = jqXHR.responseJSON || {};
                $commentErrors.text(err.message || 'Failed to update comment.');
            }
        });
    });
});
</script>

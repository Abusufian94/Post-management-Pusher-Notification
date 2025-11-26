@extends('layouts.app')

@section('title', 'Posts')

@section('content')
<style>
    .text-muted
    {
            padding-right: 10px;

    }
    </style>
<div class="container my-5">
    <h2 class="text-center mb-4">Latest Posts</h2>

    <div class="row">
        @forelse ($posts as $post)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">
                            <a href="{{ route('posts.show', $post->id) }}" class="text-decoration-none text-dark">
                                {{ $post->title }}
                            </a>
                        </h5>

                        <p class="text-muted small mb-2">
                            By {{ $post->author->name ?? 'Unknown' }} • {{ $post->created_at->diffForHumans() }} • {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
                        </p>

                        <p class="card-text flex-grow-1 text-secondary">
                            {{ Str::limit(strip_tags($post->content), 150, '...') }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm w-100">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center mb-4">
                <h5 class="text-muted py-5">No posts available yet.</h5>
            </div>
        @endforelse
    </div>

    <!-- Use Bootstrap 5 pagination view -->
    <div class="d-flex justify-content-center ">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@extends('main')
@section('title')
    Bài đăng - {{ $post->title }}
@endsection
@section('content')
<div class="container-sm mt-3 p-4">
    <h3 class="text-center">{{ $post->title }}</h3>
    <div class="container mt-2 p-3 card" style="max-width: 900px; min-height: 60vh;">
        {{ $post->description }}
    </div>
</div>

<script>
    const BASE_URL = "{{ url('') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}"
    const POST_ID = "{{ $post->id }}";
</script>
<script src="{{ @asset('js/add_post_comment.js') }}"></script>
<script src="{{ @asset('js/delete_post_comment.js') }}"></script>

@if($moderator && $moderator->permission == 'post_moderator')
    <script src="{{ @asset('js/moderator/delete_post_comment.js') }}"></script>
@endif

<script src="{{ @asset('js/interactions/upvote_comment.js') }}"></script>

@endsection
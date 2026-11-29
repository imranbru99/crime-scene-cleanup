@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Field notes on crime scene cleanup, trauma remediation, and family-safe recovery for Phoenix and Scottsdale.')

@section('content')
<section class="section">
    <div class="wrap">
        <h2>Field journal</h2>
        <p class="lede">Practical notes on crime scene cleanup, trauma remediation, and property recovery for Phoenix metro families and managers.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    @if($post->cover_image)
                        <img src="{{ $post->cover_image }}" alt="" style="width:100%;height:160px;object-fit:cover;margin-bottom:.9rem;">
                    @endif
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>No posts yet.</p></div>
            @endforelse
        </div>
        <div style="margin-top:2rem">{{ $posts->links() }}</div>
    </div>
</section>
@endsection

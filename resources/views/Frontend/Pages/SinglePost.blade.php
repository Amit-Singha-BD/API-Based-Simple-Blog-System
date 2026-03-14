@extends('Frontend.Layout.MasterLayout')
@section('content')

    @php
        use Illuminate\Support\Str;
    @endphp

    <section class="blogapp-hero blogapp-animate">
        <div class="container">
            <span class="blogapp-meta">{{ $post->category->category_name }} • {{ $post->created_at->format('d M Y') }}</span>
            <h1>{{ Str::limit($post->title, 50, '...') }}</h1>
            <p class="text-light opacity-75">By <span class="blogapp-meta">{{ $post->author }}</span></p>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <article class="blogapp-post-container blogapp-animate">
                <img src="{{ $post->image ? asset('storage/posts/' . $post->image ) : asset('storage/posts/normal.jpg') }}" alt="Cover Image" class="blogapp-post-img">

                <div class="blogapp-content-text">
                    <h2>Description</h2>
                    <p>{{ $post->description }}</p>
                </div>
            </article>
        </div>
    </section>

    <script>
        window.addEventListener("load", () => {
            document.querySelectorAll(".blogapp-animate").forEach((el, index) => {
                setTimeout(() => el.classList.add("show"), index * 200);
            });
        });

        const navbar = document.getElementById("blogappNavbar");
        window.addEventListener("scroll", () => {
            navbar.classList.toggle("blogapp-shrink", window.scrollY > 80);
        });
    </script>
@endsection

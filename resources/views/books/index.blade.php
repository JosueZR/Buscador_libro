@extends('layouts.app')
@section('title', 'Inicio')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────── --}}
<section class="hero fade-up" id="hero-section">
    <h1 class="hero-title">Descubre tu próximo<br><span>libro favorito</span></h1>
    <p class="hero-sub">Busca entre millones de títulos con Open Library</p>

    <form action="{{ route('books.search') }}" method="GET" id="hero-search-form">
        <div class="hero-search" role="search">
            <input
                type="search"
                name="q"
                id="hero-search-input"
                placeholder="Título, autor o ISBN…"
                autocomplete="off"
                aria-label="Buscar libros"
            >
            <button type="submit" id="hero-search-btn">Buscar</button>
        </div>
    </form>

    {{-- Genres --}}
    <div class="genres-row" style="justify-content:center;" id="genres-row">
        @foreach($genres as $genre)
            <a href="{{ route('books.search', ['q' => $genre]) }}"
               class="chip"
               id="genre-{{ Str::slug($genre) }}">
                {{ $genre }}
            </a>
        @endforeach
    </div>
</section>

{{-- ── Featured books ───────────────────────────────────── --}}
<section class="section" id="featured-section">
    <h2 class="section-title">Destacados del día</h2>

    @if(count($featured))
        <div class="books-grid books-grid-lg" id="featured-grid">
            @foreach($featured as $i => $book)
                <a href="{{ route('books.show', ['key' => $book['short_key']]) }}"
                   class="card book-card fade-up fade-up-{{ ($i % 3) + 1 }}"
                   id="featured-book-{{ $i }}"
                   aria-label="{{ $book['title'] }}">

                    <div class="book-card-cover">
                        @if($book['cover_url'])
                            <img src="{{ $book['cover_url'] }}"
                                 alt="Portada de {{ $book['title'] }}"
                                 loading="lazy">
                        @else
                            <div class="book-card-cover-placeholder" aria-hidden="true"></div>
                        @endif
                    </div>

                    <div class="book-card-body">
                        <div class="book-card-title">{{ Str::limit($book['title'], 50) }}</div>
                        <div class="book-card-author">{{ $book['author'] }}</div>
                        @if($book['first_publish_year'])
                            <div class="book-card-year">{{ $book['first_publish_year'] }}</div>
                        @endif
                        @if($book['rating'] > 0)
                            <div class="book-card-rating">
                                <span class="stars" aria-hidden="true">
                                    @for($s = 1; $s <= 5; $s++)
                                        {{ $s <= round($book['rating']) ? '★' : '☆' }}
                                    @endfor
                                </span>
                                <span class="rating-num">{{ $book['rating'] }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="empty" id="featured-empty">
            <div class="empty-icon"></div>
            <div class="empty-title">Cargando destacados…</div>
            <p>Intenta buscar un libro por título o autor.</p>
        </div>
    @endif
</section>

@endsection

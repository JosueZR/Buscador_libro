@extends('layouts.app')
@section('title', $query ? "Resultados para \"$query\"" : 'Buscar libros')

@section('content')
<div class="section" id="search-section">

    {{-- Header --}}
    <div class="results-header fade-up">
        @if($query)
            <p class="results-count" id="results-count">
                <strong>{{ number_format($total) }}</strong> resultados para
                <strong>"{{ $query }}"</strong>
            </p>
        @else
            <p class="results-count">Introduce un término para buscar</p>
        @endif
    </div>

    <div class="search-layout">

        {{-- ── Filters sidebar ──────────────────────────────── --}}
        <aside class="search-filters fade-up" id="filters-sidebar" aria-label="Filtros de búsqueda">
            <form action="{{ route('books.search') }}" method="GET" id="filters-form">
                <input type="hidden" name="q" value="{{ $query }}">

                <div class="filter-group">
                    <div class="filter-title">Idioma</div>
                    <select name="language" id="filter-language" class="form-control"
                            onchange="this.form.submit()">
                        <option value="">Todos</option>
                        <option value="spa" {{ ($filters['language'] ?? '') === 'spa' ? 'selected' : '' }}>Español</option>
                        <option value="eng" {{ ($filters['language'] ?? '') === 'eng' ? 'selected' : '' }}>Inglés</option>
                        <option value="fre" {{ ($filters['language'] ?? '') === 'fre' ? 'selected' : '' }}>Francés</option>
                        <option value="ger" {{ ($filters['language'] ?? '') === 'ger' ? 'selected' : '' }}>Alemán</option>
                    </select>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Año (desde – hasta)</div>
                    <div style="display:flex;gap:.5rem;">
                        <input type="number" name="year_start" id="filter-year-start"
                               class="form-control" placeholder="1900"
                               value="{{ request('year_start') }}" min="1000" max="2025">
                        <input type="number" name="year_end" id="filter-year-end"
                               class="form-control" placeholder="2025"
                               value="{{ request('year_end') }}" min="1000" max="2025">
                    </div>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Género / Tema</div>
                    <select name="subject" id="filter-subject" class="form-control"
                            onchange="this.form.submit()">
                        <option value="">Todos</option>
                        @foreach(['Fiction','Science','History','Fantasy','Romance','Philosophy','Poetry','Art'] as $sub)
                            <option value="{{ $sub }}" {{ ($filters['subject'] ?? '') === $sub ? 'selected' : '' }}>
                                {{ $sub }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-outline" style="width:100%;" id="apply-filters-btn">
                    Aplicar filtros
                </button>

                @if(count($filters))
                    <a href="{{ route('books.search', ['q' => $query]) }}"
                       class="btn btn-ghost btn-sm"
                       style="width:100%;margin-top:.5rem;text-align:center;"
                       id="clear-filters-btn">
                        Limpiar filtros
                    </a>
                @endif
            </form>
        </aside>

        {{-- ── Results grid ────────────────────────────────── --}}
        <div class="search-results" id="search-results">
            @if(count($books))
                <div class="books-grid" id="results-grid">
                    @foreach($books as $i => $book)
                        <a href="{{ route('books.show', ['key' => $book['short_key']]) }}"
                           class="card book-card fade-up"
                           id="result-book-{{ $i }}"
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
                                <div class="book-card-title">{{ Str::limit($book['title'], 55) }}</div>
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
            @elseif($query)
                <div class="empty" id="no-results">
                    <div class="empty-icon"></div>
                    <div class="empty-title">Sin resultados</div>
                    <p>No encontramos libros para <strong>"{{ $query }}"</strong>.<br>Intenta con otro término o ajusta los filtros.</p>
                </div>
            @else
                <div class="empty" id="search-prompt">
                    <div class="empty-icon"></div>
                    <div class="empty-title">¿Qué libro estás buscando?</div>
                    <p>Escribe un título, autor o ISBN en la barra de búsqueda.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', $book['title'])

@section('content')
<div class="detail-layout fade-up" id="book-detail">

    {{-- Cover --}}
    <div id="detail-cover-wrapper">
        @if($book['cover_url'])
            <div class="detail-cover">
                <img src="{{ $book['cover_url'] }}"
                     alt="Portada de {{ $book['title'] }}"
                     id="detail-cover-img">
            </div>
        @else
            <div class="detail-cover-placeholder" id="detail-cover-placeholder" aria-hidden="true"></div>
        @endif
    </div>

    {{-- Info --}}
    <div class="detail-info" id="detail-info">

        {{-- Breadcrumb --}}
        <nav class="detail-breadcrumb" aria-label="Migas de pan">
            <a href="{{ route('home') }}" id="breadcrumb-home">Inicio</a> /
            <a href="{{ url()->previous() }}" id="breadcrumb-back">← Resultados</a>
        </nav>

        <h1 class="detail-title" id="detail-title">{{ $book['title'] }}</h1>

        {{-- Subjects --}}
        @if(count($book['subjects']))
            <div class="detail-subjects" id="detail-subjects">
                @foreach($book['subjects'] as $subject)
                    <a href="{{ route('books.search', ['q' => $subject]) }}"
                       class="chip"
                       id="subject-{{ Str::slug($subject) }}">
                        {{ Str::limit($subject, 30) }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Description --}}
        @if($book['description'])
            <p class="detail-description" id="detail-description">
                {{ Str::limit($book['description'], 600) }}
            </p>
        @else
            <p class="detail-description" id="detail-description-empty" style="font-style:italic;opacity:.6">
                Sin descripción disponible para este libro.
            </p>
        @endif

        {{-- Links --}}
        @if(count($book['links']))
            <div class="detail-meta" id="detail-links">
                @foreach(array_slice($book['links'], 0, 2) as $link)
                    <a href="{{ $link['url'] ?? '#' }}"
                       target="_blank" rel="noopener"
                       class="chip">
                        {{ $link['title'] ?? 'Ver más' }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Actions --}}
        <div class="detail-actions" id="detail-actions">

            {{-- Add to list --}}
            @auth
                @php
                    $inList = auth()->user()
                        ? \App\Models\ReadingList::where('user_id', auth()->id())
                            ->where('book_key', $book['key'])
                            ->first()
                        : null;
                @endphp

                @if($inList)
                    <span class="btn btn-ghost" id="detail-in-list-badge">
                        ✓ En tu lista
                        <span class="badge badge-{{ $inList->status_class }}">
                            {{ $inList->status_label }}
                        </span>
                    </span>
                    <a href="{{ route('reading-list.index') }}" class="btn btn-outline" id="detail-go-list-btn">
                        Ver mi lista
                    </a>
                @else
                    <form action="{{ route('reading-list.store') }}" method="POST" id="detail-add-form">
                        @csrf
                        <input type="hidden" name="book_key"   value="{{ $book['key'] }}">
                        <input type="hidden" name="title"      value="{{ $book['title'] }}">
                        <input type="hidden" name="cover_url"  value="{{ $book['cover_url'] }}">
                        <button type="submit" class="btn btn-primary" id="detail-save-btn">
                            Guardar en lista
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('auth.login') }}" class="btn btn-primary" id="detail-login-btn">
                    Inicia sesión para guardar
                </a>
            @endauth

            {{-- Read online --}}
            <a href="https://openlibrary.org{{ $book['key'] }}"
               target="_blank" rel="noopener"
               class="btn btn-outline"
               id="detail-read-online-btn">
               Ver en Open Library
            </a>
        </div>
    </div>
</div>
@endsection

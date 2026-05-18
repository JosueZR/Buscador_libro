@extends('layouts.app')
@section('title', 'Mi Lista de Lectura')

@section('content')
<div class="section" id="my-list-section">

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:.8rem;">
        <h1 class="section-title" id="my-list-title">Mi lista de lectura</h1>
        <a href="{{ route('books.search') }}" class="btn btn-primary btn-sm" id="add-book-btn">
            + Buscar libros
        </a>
    </div>

    {{-- Status Tabs --}}
    <div class="list-tabs" id="list-tabs" role="tablist">
        @php
            $tabs = [
                'todos'       => ['label' => 'Todos'],
                'leyendo'     => ['label' => 'Leyendo'],
                'quiero_leer' => ['label' => 'Para leer'],
                'leido'       => ['label' => 'Leídos'],
            ];
        @endphp

        @foreach($tabs as $key => $tab)
            <a href="{{ route('reading-list.index', ['status' => $key]) }}"
               class="list-tab {{ $status === $key ? 'active' : '' }}"
               id="tab-{{ $key }}"
               role="tab"
               aria-selected="{{ $status === $key ? 'true' : 'false' }}">
                {{ $tab['label'] }}
                <span class="list-count">{{ $counts[$key] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Table --}}
    @if($books->isNotEmpty())
        <div style="overflow-x:auto;">
            <table class="list-table" id="reading-list-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Año</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $item)
                        <tr id="list-row-{{ $item->id }}">
                            {{-- Book info --}}
                            <td>
                                <div class="list-book-cell">
                                    @if($item->cover_url)
                                        <img src="{{ $item->cover_url }}"
                                             alt="{{ $item->title }}"
                                             class="list-book-thumb"
                                             loading="lazy">
                                    @else
                                        <div class="list-book-thumb-placeholder" aria-hidden="true"></div>
                                    @endif
                                    <div>
                                        <a href="{{ route('books.show', ['key' => str_replace('/works/', '', $item->book_key)]) }}"
                                           class="list-book-title"
                                           id="list-book-title-{{ $item->id }}">
                                            {{ Str::limit($item->title, 50) }}
                                        </a>
                                    </div>
                                </div>
                            </td>

                            {{-- Author --}}
                            <td>
                                <span class="list-book-author" id="list-book-author-{{ $item->id }}">
                                    {{ $item->author ?? '—' }}
                                </span>
                            </td>

                            {{-- Year --}}
                            <td>
                                <span style="color:var(--text-faint);font-size:.85rem;">
                                    {{ $item->first_publish_year ?? '—' }}
                                </span>
                            </td>

                            {{-- Status badge + inline change --}}
                            <td>
                                <form action="{{ route('reading-list.update', $item->id) }}"
                                      method="POST"
                                      id="status-form-{{ $item->id }}">
                                    @csrf @method('PATCH')
                                    <select name="status"
                                            id="status-select-{{ $item->id }}"
                                            class="form-control"
                                            style="padding:.3rem .6rem;font-size:.8rem;"
                                            onchange="this.form.submit()">
                                        <option value="quiero_leer" {{ $item->status === 'quiero_leer' ? 'selected' : '' }}>Para leer</option>
                                        <option value="leyendo"     {{ $item->status === 'leyendo'     ? 'selected' : '' }}>Leyendo</option>
                                        <option value="leido"       {{ $item->status === 'leido'       ? 'selected' : '' }}>Leído</option>
                                    </select>
                                </form>
                            </td>

                            {{-- Delete --}}
                            <td>
                                <form action="{{ route('reading-list.destroy', $item->id) }}"
                                      method="POST"
                                      id="delete-form-{{ $item->id }}"
                                      onsubmit="return confirm('¿Eliminar este libro de tu lista?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            id="delete-btn-{{ $item->id }}"
                                            aria-label="Eliminar {{ $item->title }}">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty" id="empty-list">
            <div class="empty-icon"></div>
            <div class="empty-title">Tu lista está vacía</div>
            <p style="margin-bottom:1.2rem;">
                {{ $status !== 'todos' ? 'No tienes libros con este estado.' : 'Aún no has agregado ningún libro.' }}
            </p>
            <a href="{{ route('books.search') }}" class="btn btn-primary" id="empty-search-btn">
                Buscar libros
            </a>
        </div>
    @endif
</div>
@endsection

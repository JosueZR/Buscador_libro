<?php

namespace App\Http\Controllers;

use App\Models\ReadingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingListController extends Controller
{
    /**
     * Display the authenticated user's reading list.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'todos');
        $userId = Auth::id();

        $query = ReadingList::where('user_id', $userId)->orderBy('updated_at', 'desc');

        if ($status !== 'todos') {
            $query->byStatus($status);
        }

        $books = $query->get();

        $counts = [
            'todos'       => ReadingList::where('user_id', $userId)->count(),
            'leyendo'     => ReadingList::where('user_id', $userId)->byStatus('leyendo')->count(),
            'quiero_leer' => ReadingList::where('user_id', $userId)->byStatus('quiero_leer')->count(),
            'leido'       => ReadingList::where('user_id', $userId)->byStatus('leido')->count(),
        ];

        return view('reading-list.index', compact('books', 'status', 'counts'));
    }

    /**
     * Add a book to the reading list.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_key'           => 'required|string|max:255',
            'title'              => 'required|string|max:500',
            'author'             => 'nullable|string|max:255',
            'cover_url'          => 'nullable|string|max:500',
            'first_publish_year' => 'nullable|integer',
            'status'             => 'nullable|in:quiero_leer,leyendo,leido',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status']  = $validated['status'] ?? 'quiero_leer';

        ReadingList::firstOrCreate(
            ['user_id' => Auth::id(), 'book_key' => $validated['book_key']],
            $validated
        );

        return back()->with('success', '¡Libro agregado a tu lista!');
    }

    /**
     * Update the reading status of a book.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:quiero_leer,leyendo,leido',
        ]);

        $item = ReadingList::where('user_id', Auth::id())->findOrFail($id);
        $item->update($validated);

        return back()->with('success', 'Estado actualizado.');
    }

    /**
     * Remove a book from the reading list.
     */
    public function destroy(int $id)
    {
        ReadingList::where('user_id', Auth::id())->findOrFail($id)->delete();

        return back()->with('success', 'Libro eliminado de tu lista.');
    }
}

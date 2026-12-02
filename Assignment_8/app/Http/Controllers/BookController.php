<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
class BookController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
            'category_id' => 'nullable|integer|exists:categories,id'
        ]);
        $query = Book::with('category')->orderBy('id');
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%'.$request->search.'%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        return response()->json($query->paginate(10)->withQueryString());
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'category_id' => 'required|integer|exists:categories,id'
        ]);
        return response()->json(Book::create($data), 201);
    }
    public function show(Book $book)
    {
        return response()->json($book->load('category'));
    }
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0|max:99999999.99',
            'category_id' => 'sometimes|required|integer|exists:categories,id'
        ]);
        $book->update($data);
        return response()->json($book);
    }
    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(['message' => 'Book deleted']);
    }
}

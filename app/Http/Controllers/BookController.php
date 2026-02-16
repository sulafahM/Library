<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Requests\BookRequest;


class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $books = Book::paginate(10);
        return response()->json($books);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request)
    {
        
        $validate = $request -> validated();
     
        // $user = User::create
        $book = Book::create ([
        'title' => $validate['title'],
        'author' => $validate['author']
        ]);

        return response()->json([
          'book' => $book,
        ],201);

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BookRequest $request, string $id)
    {
        //
  $book = Book::find($id);
 $validate = $request -> validated();
 $book->update($validate->validated());
  return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book
        ]);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
      $book = Book::find($id);
      if (! $book) {
            return response()->json([
        'message' => 'Book not found'], 404);
        }

        $book->delete();

        return response()->json([
        'message' => 'Book deleted successfully']);
    

    }
}

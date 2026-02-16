<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
           $reviews = Review::paginate(10);
        return response()->json($reviews);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store (ReviewRequest $request)
    {
        //
        // $book = Book::where('title', $request->book_title)->first();
        $validate = $request -> validated();
        
          $book = Book::where('title', $request->title)->first();

    if (!$book) {
        return response()->json(['message' => 'Book not found'], 404);
    }
        $reviews = Review::create ([
        'review' => $validate['review'],
        'rate' => $validate['rate'],
        //'bookName' => $validate['bookName'],
        'book_id' =>$book->id,
        ]);

         return response()->json([
          'review' => $reviews,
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
    public function update(Request $request, string $id)
    {
        //
         $reviews = Review::find($id);
 $validate = $request -> validated();
 $reviews->update($validate->validated());
  return response()->json([
            'message' => 'Review updated successfully',
            'review' => $reviews
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
         $reviews = Review::find($id);
      if (! $reviews) {
            return response()->json([
        'message' => 'Review not found'], 404);
        }

        $reviews->delete();

        return response()->json([
        'message' => 'Review deleted successfully']);
    
    }
}

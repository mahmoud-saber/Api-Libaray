<?php

use App\Models\Book;
use App\Models\Author;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;



//Auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

//routes auhentication
Route::prefix('v1')->group(function () {
    Route::middleware(['auth:sanctum'])->group(function () {
        //API Resource routes Authors, Books, Members, Borrowings and User details
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('authors', AuthorController::class);
        Route::apiResource('books', BookController::class);
        Route::apiResource('members', MemberController::class);
        Route::apiResource('borrowings', BorrowingController::class)->only(['index', 'store', 'show']);
        ///return borrowed books that are overdue
        Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);
        Route::get('borrowings/overdue/lisit', [BorrowingController::class, 'overdueBorrowings']);


        // statistics routes
        Route::get('statistics', function () {
            return response()->json([
                'total_books' => Book::count(),
                'total_authors' => Author::count(),
                'total_members' => Member::count(),
                'total_borrowings' => Borrowing::count(),
                'currently_borrowed_books' => Borrowing::where('status', 'borrowed')->count(),
                'overdue_borrowings' => Borrowing::where('status', 'overdue')->count(),
            ]);
        });
    });
});
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use App\Http\Resources\BorrowingResource;
use App\Models\Book;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    /**
     * عرض جميع عمليات الاستعارة مع الفلترة (حسب العضو أو الكتاب أو الحالة أو التاريخ)
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'member']);

        // فلترة حسب العضو
        if ($request->has('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        // فلترة حسب الكتاب
        if ($request->has('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        // فلترة حسب الحالة (borrowed, returned, overdue)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب تاريخ الاستعارة
        if ($request->has('borrowed_date')) {
            $query->whereDate('borrowed_date', $request->borrowed_date);
        }

        // فلترة حسب تاريخ الاستحقاق
        if ($request->has('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        $borrowings = $query->orderBy('borrowed_date', 'desc')->paginate(10);

        return response()->json([
            'message' => 'قائمة عمليات الاستعارة (مع الفلاتر)',
            'filters' => $request->all(),
            'data' => BorrowingResource::collection($borrowings)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */ public function store(StoreBorrowingRequest $request)
    {
        $book = Book::findOrFail($request->book_id);
        if (!$book->isAvailable()) {
            return response()->json(['message' => 'الكتاب غير متاح للاستعارة'], 422);

        }
        $borrowing = Borrowing::create($request->validated());
        // تحديث حالة توفر الكتاب
        $book->borrow();
        return response()->json([
            'message' => 'تم إنشاء عملية الاستعارة بنجاح',
            'data' => new BorrowingResource($borrowing->load('book', 'member')),
        ], 201);

    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $borrowing = Borrowing::with(['book', 'member'])->find($id);

        if (!$borrowing) {
            return response()->json(['message' => 'عملية الاستعارة غير موجودة'], 422);
        }

        return new BorrowingResource($borrowing);
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return response()->json(['message' => 'تم إرجاع الكتاب بالفعل'], 422);
        }
        $borrowing->update([
            'returned_date' => now(),
            'status' => 'returned',
        ]);
        //update book availability
        $borrowing->book->returnBook();
        return response()->json([
            'message' => 'تم إرجاع الكتاب بنجاح',
            'data' => new BorrowingResource($borrowing->load('book', 'member')),
        ]);
    }

    public function overdueBorrowings()
    {
        $overdueBorrowings = Borrowing::with(['book', 'member'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        // تحديث الحالة في قاعدة البيانات
        Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);



        return response()->json([
            'message' => 'قائمة عمليات الاستعارة المتأخرة',
            'data' => BorrowingResource::collection($overdueBorrowings)
        ]);
    }
}

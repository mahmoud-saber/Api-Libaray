<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Resources\BookResource;
use App\Http\Requests\StoreBookRequest;

class BookController extends Controller
{
    /**
     * عرض قائمة الكتب
     */
    // public function index()
    // {
    //     try {
    //         $books = Book::with('author')->paginate(10)->get();

    //         if ($books->isEmpty()) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'لا توجد كتب في قاعدة البيانات حالياً.',
    //                 'data' => [],
    //             ], 404);
    //         }

    //         return BookResource::collection($books);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'حدث خطأ أثناء جلب قائمة الكتب.',
    //             'error' => $e->getMessage(), // اختياري
    //         ], 500);
    //     }
    // }
    public function index(Request $request)
    {
        try {
            // بدء الاستعلام مع علاقة المؤلف
            $query = Book::with('author');

            // 🔍 البحث في العنوان، رقم الكتاب، أو اسم المؤلف
            if ($request->filled('search')) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhereHas('author', function ($authorQuery) use ($search) {
                            $authorQuery->where('name', 'like', "%{$search}%");
                        });
                });
            }

            // 🎭 تصفية حسب النوع (genre)
            if ($request->filled('genre')) {
                $query->where('genre', $request->input('genre'));
            }

            // 🧭 الترتيب حسب عمود محدد واتجاه محدد
            $sortBy = $request->input('sort_by', 'created_at'); // العمود الافتراضي
            $sortOrder = $request->input('sort_order', 'desc'); // الاتجاه الافتراضي

            // تأكيد أن القيم صالحة قبل الترتيب
            $allowedSorts = ['title', 'created_at', 'isbn'];
            $allowedOrders = ['asc', 'desc'];

            if (!in_array($sortBy, $allowedSorts)) {
                $sortBy = 'created_at';
            }

            if (!in_array(strtolower($sortOrder), $allowedOrders)) {
                $sortOrder = 'desc';
            }

            $query->orderBy($sortBy, $sortOrder);

            // 📄 تنفيذ الاستعلام مع التصفح
            $books = $query->paginate(5);

            // 🕳️ التحقق من وجود نتائج
            if ($books->isEmpty()) {
                return response()->json([
                    'status'  => false,
                    'message' => $request->filled('search')
                        ? "لا توجد نتائج مطابقة لبحثك."
                        : 'لا توجد كتب في قاعدة البيانات حالياً.',
                    'data'    => [],
                ], 404);
            }

            // ✅ إرجاع النتيجة
            return response()->json([
                'status'  => true,
                'message' => 'تم جلب البيانات بنجاح.',
                'data'    => $books,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'حدث خطأ أثناء جلب قائمة الكتب.',
                'error'   => $e->getMessage(), // اختياري لأغراض التصحيح
            ], 500);
        }
    }



    /**
     * تخزين كتاب جديد في قاعدة البيانات
     */
    public function store(StoreBookRequest $request)
    {
        try {
            $book = Book::create($request->validated());
            $book->load('author');

            return (new BookResource($book))
                ->additional([
                    'status' => true,
                    'message' => 'تم إضافة الكتاب بنجاح.',
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء إضافة الكتاب.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض كتاب محدد
     */
    public function show(string $id)
    {
        try {
            $book = Book::with('author')->find($id);

            if (!$book) {
                return response()->json([
                    'message' => 'الكتاب غير موجود',
                    'status' => 404
                ], 404);
            }

            return new BookResource($book);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء جلب بيانات الكتاب',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /**
     * تحديث بيانات الكتاب
     */
    public function update(StoreBookRequest $request, string $id)
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json([
                    'message' => 'الكتاب غير موجود',
                    'status' => 404
                ], 404);
            }

            $book->update($request->validated());
            $book->load('author');

            return (new BookResource($book))
                ->additional([
                    'status' => true,
                    'message' => 'تم تحديث بيانات الكتاب بنجاح.',
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء تحديث بيانات الكتاب',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /**
     * حذف كتاب من قاعدة البيانات
     */
    public function destroy(string $id)
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json([
                    'status' => false,
                    'message' => 'الكتاب غير موجود.',
                ], 404);
            }

            $book->delete();

            return response()->json([
                'status' => true,
                'message' => 'تم حذف الكتاب بنجاح.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء حذف الكتاب.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

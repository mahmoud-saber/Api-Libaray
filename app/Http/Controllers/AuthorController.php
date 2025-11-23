<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use App\Http\Resources\AuthorResource;
use App\Http\Requests\StoreAuthorRequest;

class AuthorController extends Controller
{
    /**
     * عرض قائمة المؤلفين
     */
    public function index()
    {
        try {
            $authors = Author::with('books')->paginate(10);

            if ($authors->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'لا يوجد مؤلفون في قاعدة البيانات حالياً.',
                    'data' => [],
                ], 404);
            }

            return AuthorResource::collection($authors);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء جلب قائمة المؤلفين.',
                'error' => $e->getMessage(), // اختياري
            ], 500);
        }
    }

    /**
     * إضافة مؤلف جديد
     */
    public function store(StoreAuthorRequest $request)
    {
        try {
            $author = Author::create($request->validated());

            return (new AuthorResource($author))
                ->additional([
                    'status' => true,
                    'message' => 'تم إضافة المؤلف بنجاح.',
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء إضافة المؤلف.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض مؤلف محدد
     */
    public function show($id)
    {
        try {
            $author = Author::find($id);

            if (!$author) {
                return response()->json([
                    'status' => false,
                    'message' => 'المؤلف غير موجود في قاعدة البيانات.',
                ], 404);
            }

            return (new AuthorResource($author))
                ->additional([
                    'status' => true,
                    'message' => 'تم جلب بيانات المؤلف بنجاح.',
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء جلب بيانات المؤلف.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * تحديث بيانات المؤلف
     */
    public function update(StoreAuthorRequest $request, $id)
    {
        try {
            $author = Author::find($id);

            if (!$author) {
                return response()->json([
                    'status' => false,
                    'message' => 'المؤلف غير موجود في قاعدة البيانات.',
                ], 404);
            }

            $author->update($request->validated());

            return (new AuthorResource($author))
                ->additional([
                    'status' => true,
                    'message' => 'تم تحديث بيانات المؤلف بنجاح.',
                ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء تحديث بيانات المؤلف.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * حذف مؤلف
     */
    public function destroy($id)
    {
        try {
            $author = Author::find($id);

            if (!$author) {
                return response()->json([
                    'status' => false,
                    'message' => 'المؤلف غير موجود.',
                ], 404);
            }

            $author->delete();

            return response()->json([
                'status' => true,
                'message' => 'تم حذف المؤلف بنجاح.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء حذف المؤلف.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

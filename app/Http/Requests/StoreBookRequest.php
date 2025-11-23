<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'description' => 'nullable|string',
            'published_at' => 'required|date',
            'genre' => 'required|string|max:100',
            'author_id' => 'required|exists:authors,id',
            'total_copies' => 'required|integer|min:1',
            'available_copies' => 'required|integer|min:0',
            'cover_image' => 'nullable|url',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inavailable',
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'يجب إدخال عنوان الكتاب.',
            'title.string' => 'عنوان الكتاب يجب أن يكون نصًا.',
            'title.max' => 'عنوان الكتاب لا يجب أن يتجاوز 255 حرفًا.',
            'isbn.required' => 'يجب إدخال رقم ISBN.',
            'isbn.string' => 'رقم ISBN يجب أن يكون نصًا.',
            'isbn.unique' => 'رقم ISBN موجود مسبقًا.',
            'published_at.required' => 'يجب إدخال تاريخ النشر.',
            'published_at.date' => 'تاريخ النشر يجب أن يكون تاريخًا صالحًا.',
            'author_id.required' => 'يجب إدخال معرف المؤلف.',
            'author_id.exists' => 'المؤلف المحدد غير موجود.',
            'total_copies.required' => 'يجب إدخال إجمالي النسخ.',
            'total_copies.integer' => 'إجمالي النسخ يجب أن يكون عددًا صحيحًا.',
            'total_copies.min' => 'إجمالي النسخ يجب أن يكون على الأقل 1.',
            'available_copies.required' => 'يجب إدخال النسخ المتاحة.',
            'available_copies.integer' => 'النسخ المتاحة يجب أن تكون عددًا صحيحًا.',
            'available_copies.min' => 'النسخ المتاحة لا يمكن أن تكون أقل من 0.',
            'price.required' => 'يجب إدخال سعر الكتاب.',
            'price.numeric' => 'سعر الكتاب يجب أن يكون رقمًا.',
            'price.min' => 'سعر الكتاب لا يمكن أن يكون أقل من 0.',
            'status.required' => 'يجب إدخال حالة الكتاب.',
            'status.in' => 'حالة الكتاب يجب أن تكون واحدة من القيم التالية: available, unavailable, reserved.',
        ];
    }
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'حدثت أخطاء في التحقق من البيانات',
            'errors' => $validator->errors(),
        ], 422));
    }
}

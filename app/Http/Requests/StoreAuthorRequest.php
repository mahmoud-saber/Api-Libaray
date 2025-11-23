<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:authors,name',
            'bio' => 'nullable|string',
            'nationality' => 'required|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'يجب إدخال اسم المؤلف.',
            'name.string' => 'اسم المؤلف يجب أن يكون نصًا.',
            'name.max' => 'اسم المؤلف لا يجب أن يتجاوز 255 حرفًا.',
            'name.unique' => 'اسم المؤلف موجود مسبقًا.',
            'bio.string' => 'السيرة الذاتية يجب أن تكون نصًا.',
            'nationality.required' => 'يجب إدخال جنسية المؤلف.',
            'nationality.string' => 'جنسية المؤلف يجب أن تكون نصًا.',
            'nationality.max' => 'الجنسية لا يجب أن تتجاوز 100 حرف.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'حدثت أخطاء في التحقق من البيانات',
            'errors' => $validator->errors(),
        ], 422));
    }
}
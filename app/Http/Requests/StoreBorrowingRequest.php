<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id'      => 'required|exists:members,id',
            'book_id'        => 'required|exists:books,id',
            'borrowed_date'  => 'required|date',
            'due_date'       => 'required|date|after_or_equal:borrowed_date',
            'status'         => 'required|in:borrowed,returned,overdue',
            'returned_date'  => 'nullable|date|after_or_equal:borrowed_date',
        ];
    }
}

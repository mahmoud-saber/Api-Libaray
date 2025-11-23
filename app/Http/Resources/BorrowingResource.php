<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'book' => new BookResource($this->whenLoaded('book')),
            'member' => new MemberResource($this->whenLoaded('member')),
            'is_overdue' => $this->isOverdue(),
            'borrowed_date' => $this->borrowed_date,
            'due_date' => $this->due_date,
            'returned_date' => $this->returned_date,
            'status' => $this->status,
            'created_at' => $this->created_at, 
            'updated_at' => $this->updated_at,
        ];
    }
}

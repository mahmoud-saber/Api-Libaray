<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Resources\MemberResource;
use App\Http\Requests\StoreMemberRequest;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $queryu = Member::with('activeBorrowings');
            if ($request->filled('search')) {
                $search = $request->input('search');
                $queryu->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('membership_date', 'like', "%{$search}%");
                });
            }
            $members = $queryu->paginate(5);
            return response()->json([
                'status' => 'success',
                'data' => MemberResource::collection($members),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve members.',
            ], 500);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemberRequest $request)
    {
        $members = Member::create($request->validated());
        return response()->json([
            'status' => 'success',
            'data' => new MemberResource($members),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $members = Member::with('activeBorrowings')->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => new MemberResource($members),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMemberRequest $request, string $id)
    {
        $members = Member::findOrFail($id);
        $members->update($request->validated());
        return response()->json([
            'status' => 'success',
            'data' => new MemberResource($members),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $members = Member::findOrFail($id);
        $members->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Member deleted successfully.',
        ], 200);
    }
}

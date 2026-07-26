<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Inovice;
use Illuminate\Http\Request;

use function Illuminate\Support\now;

final class InoviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inovices = [
            [
                'id' => 445,
                'uuid' => 'GHFHQGMWGWQ19990',
                'title' => 'I need help modifying package.',
                'body' => 'X and Y is not working within my modification. I need help setting it up. it would be really valuable for me.',
                'user_id' => 4,
                'status' => 'active',
                'priority' => 'usual',
                'date_posted' => today()
            ],
            []
        ];

        return response()->json($inovices);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'string|required',
            'description' => 'string|required',
        ]);

        Inovice::create($validated);

        return response()->json([
            'message' => 'Entity created!'
        ], 201);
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

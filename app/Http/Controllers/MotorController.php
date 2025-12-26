<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $motors = Motor::with('user')->get();
        return response()->json($motors);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('motors', 'public');
        }

        $motor = Motor::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image_path' => $imagePath,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($motor, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $motor = Motor::with('user')->findOrFail($id);
        return response()->json($motor);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $motor = Motor::findOrFail($id);



        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|integer|min:0',
            'description' => 'sometimes|required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($motor->image_path) {
                Storage::disk('public')->delete($motor->image_path);
            }
            $imagePath = $request->file('image')->store('motors', 'public');
            $motor->image_path = $imagePath;
        }

        $motor->update($request->only(['name', 'price', 'description']));

        return response()->json($motor);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $motor = Motor::findOrFail($id);

        // Check if user owns the motor
        if ($motor->user_id !== request()->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($motor->image_path) {
            Storage::disk('public')->delete($motor->image_path);
        }

        $motor->delete();

        return response()->json(['message' => 'Motor deleted successfully']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function showH(Request $request)
    {
        $habits = Habit::where('user_id', $request->user()->id)->get();

        return response()->json([
            'success' => true,
            'data' => $habits,
            'message' => 'Habits list'
        ]);
    }

    public function store(Request $request)
    {
        $habit = Habit::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'frequency' => $request->frequency,
            'target_days' => $request->target_days,
            'color' => $request->color,
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'success' => true,
            'data' => $habit,
            'message' => 'Habit created'
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $habit = Habit::where('user_id', $request->user()->id)->find($id);

        if (!$habit) {
            return response()->json([
                'success' => false,
                'message' => 'Habit not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $habit,
            'message' => 'Habit details'
        ]);
    }

    public function update(Request $request, $id)
    {
        $habit = Habit::where('user_id', $request->user()->id)->find($id);

        if (!$habit) {
            return response()->json([
                'success' => false,
                'message' => 'Habit not found'
            ], 404);
        }

        $habit->update([
            'title' => $request->title,
            'description' => $request->description,
            'frequency' => $request->frequency,
            'target_days' => $request->target_days,
            'color' => $request->color,
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'success' => true,
            'data' => $habit,
            'message' => 'Habit updated'
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $habit = Habit::where('user_id', $request->user()->id)->find($id);

        if (!$habit) {
            return response()->json([
                'success' => false,
                'message' => 'Habit not found'
            ], 404);
        }

        $habit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Habit deleted'
        ]);
    }
}
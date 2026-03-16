<?php

use App\Models\HabitLog;
use App\Models\Habit;

class LogsController extends Controller
{
    public function index($id)
    {
        $logs = HabitLog::where('habit_id',$id)->get();
        return response()->json($logs);
    }

    public function store(Request $request,$id)
    {
        $log = HabitLog::create([
            'habit_id' => $id,
            'completed_at' => now(),
            'note' => $request->note
        ]);

        return response()->json($log);
    }

    public function destroy($id,$logId)
    {
        $log = HabitLog::findOrFail($logId);
        $log->delete();

        return response()->json(['message'=>'log deleted']);
    }
}
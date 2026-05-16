<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Http\Resources\ScheduleResource;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        return ScheduleResource::collection(Schedule::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => 'required|string',
            'topic' => 'required|string',
            'time' => 'required|string',
            'status' => 'required|string',
            'attended' => 'integer',
            'total' => 'required|integer',
        ]);

        $schedule = Schedule::create($validated);

        return new ScheduleResource($schedule);
    }

    public function show(Schedule $schedule)
    {
        return new ScheduleResource($schedule);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'class_name' => 'string',
            'topic' => 'string',
            'time' => 'string',
            'status' => 'string',
            'attended' => 'integer',
            'total' => 'integer',
        ]);

        $schedule->update($validated);

        return new ScheduleResource($schedule);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return response()->noContent();
    }
}

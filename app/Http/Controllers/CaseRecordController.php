<?php

namespace App\Http\Controllers;

use App\Models\CaseRecord;
use App\Http\Resources\CaseRecordResource;
use Illuminate\Http\Request;

class CaseRecordController extends Controller
{
    public function index()
    {
        return CaseRecordResource::collection(CaseRecord::with('student')->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'kasus' => 'required|string',
            'poin' => 'required|integer',
            'status' => 'required|string',
            'visit' => 'boolean',
            'date' => 'required|date',
        ]);

        $record = CaseRecord::create($validated);

        return new CaseRecordResource($record);
    }

    public function show(CaseRecord $caseRecord)
    {
        return new CaseRecordResource($caseRecord->load('student'));
    }

    public function update(Request $request, CaseRecord $caseRecord)
    {
        $validated = $request->validate([
            'student_id' => 'exists:students,id',
            'kasus' => 'string',
            'poin' => 'integer',
            'status' => 'string',
            'visit' => 'boolean',
            'date' => 'date',
        ]);

        $caseRecord->update($validated);

        return new CaseRecordResource($caseRecord);
    }

    public function destroy(CaseRecord $caseRecord)
    {
        $caseRecord->delete();
        return response()->noContent();
    }
}

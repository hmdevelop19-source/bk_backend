<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Http\Resources\CounselingSessionResource;
use Illuminate\Http\Request;

class CounselingSessionController extends Controller
{
    public function index()
    {
        return CounselingSessionResource::collection(CounselingSession::with('student')->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'topik' => 'required|string',
            'jenis' => 'required|in:Individu,Kelompok',
            'status' => 'required|string',
            'durasi' => 'nullable|string',
            'signature' => 'boolean',
        ]);

        $session = CounselingSession::create($validated);

        return new CounselingSessionResource($session);
    }

    public function show(CounselingSession $counselingSession)
    {
        return new CounselingSessionResource($counselingSession->load('student'));
    }

    public function update(Request $request, CounselingSession $counselingSession)
    {
        $validated = $request->validate([
            'student_id' => 'exists:students,id',
            'tanggal' => 'date',
            'topik' => 'string',
            'jenis' => 'in:Individu,Kelompok',
            'status' => 'string',
            'durasi' => 'nullable|string',
            'signature' => 'boolean',
        ]);

        $counselingSession->update($validated);

        return new CounselingSessionResource($counselingSession);
    }

    public function destroy(CounselingSession $counselingSession)
    {
        $counselingSession->delete();
        return response()->noContent();
    }
}

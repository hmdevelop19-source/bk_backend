<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StudentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Student::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        if ($request->has('kelas') && $request->kelas !== 'Semua') {
            $query->where('kelas', $request->kelas);
        }

        return StudentResource::collection($query->latest()->paginate(10));
    }

    public function store(Request $request): StudentResource
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'nis' => 'required|string|unique:students,nis',
            'kelas' => 'required|string',
            'jk' => 'required|in:L,P',
            'status' => 'required|string',
            'hp' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        $student = Student::create($validated);

        return new StudentResource($student);
    }

    public function show(Student $student): StudentResource
    {
        return new StudentResource($student->load(['sessions', 'records']));
    }

    public function update(Request $request, Student $student): StudentResource
    {
        $validated = $request->validate([
            'nama' => 'string',
            'nis' => 'string|unique:students,nis,' . $student->id,
            'kelas' => 'string',
            'jk' => 'in:L,P',
            'status' => 'string',
            'hp' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        $student->update($validated);

        return new StudentResource($student);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->noContent();
    }
}

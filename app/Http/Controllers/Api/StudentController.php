<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classRoom');

        if ($request->search) {
            $query->where('name','like','%'.$request->search.'%');
        }

        return $query->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required',
            'email'         => 'required|email|unique:students',
            'phone'         => 'nullable',
            'birth_date'    => 'nullable|date',
            'class_room_id' => 'required|exists:class_rooms,id'
        ]);

        return Student::create($data);
    }

    public function show(Student $student)
    {
        return $student->load('classRoom','attendances','grades.exam');
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name'          => 'sometimes|required',
            'email'         => 'sometimes|required|email|unique:students,email,' . $student->id,
            'phone'         => 'nullable',
            'birth_date'    => 'nullable|date',
            'class_room_id' => 'sometimes|exists:class_rooms,id'
        ]);

        $student->update($data);
        return $student;
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message'=>'Student deleted']);
    }
}
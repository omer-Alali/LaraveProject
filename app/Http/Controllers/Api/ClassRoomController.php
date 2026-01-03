<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoom;

class ClassRoomController extends Controller
{
    public function index()
    {
        return ClassRoom::with('teacher','students')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required',
            'section'    => 'nullable',
            'teacher_id' => 'nullable|exists:users,id'
        ]);

        return ClassRoom::create($data);
    }

    public function show(ClassRoom $classRoom)
    {
        return $classRoom->load('students','teacher');
    }

    public function update(Request $request, ClassRoom $classRoom)
    {
        $classRoom->update($request->all());
        return $classRoom;
    }

    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();
        return response()->json(['message' => 'Class deleted']);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        return Subject::with('teacher')->paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required',
            'teacher_id' => 'nullable|exists:users,id'
        ]);

        return Subject::create($data);
    }

    public function show(Subject $subject)
    {
        return $subject->load('teacher','exams');
    }

    public function update(Request $request, Subject $subject)
    {
        $subject->update($request->all());
        return $subject;
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return response()->json(['message'=>'Subject deleted']);
    }
}
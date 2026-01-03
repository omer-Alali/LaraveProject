<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;

class ExamController extends Controller
{
    public function index()
    {
        return Exam::with('subject','grades.student')->paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required',
            'subject_id' => 'required|exists:subjects,id',
            'date'       => 'required|date',
            'max_score'  => 'nullable|integer'
        ]);

        return Exam::create($data);
    }

    public function show(Exam $exam)
    {
        return $exam->load('subject','grades.student');
    }

    public function update(Request $request, Exam $exam)
    {
        $exam->update($request->all());
        return $exam;
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return response()->json(['message'=>'Exam deleted']);
    }
}
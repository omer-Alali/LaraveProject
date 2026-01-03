<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with('student','exam');

        if ($request->student_id) {
            $query->where('student_id',$request->student_id);
        }

        if ($request->exam_id) {
            $query->where('exam_id',$request->exam_id);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'exam_id'    => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'score'      => 'required|integer|min:0'
        ]);

        return Grade::updateOrCreate(
            ['exam_id'=>$data['exam_id'],'student_id'=>$data['student_id']],
            ['score'=>$data['score']]
        );
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return response()->json(['message'=>'Grade deleted']);
    }}
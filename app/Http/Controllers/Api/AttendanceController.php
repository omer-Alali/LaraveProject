<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('student');

        if ($request->student_id) {
            $query->where('student_id',$request->student_id);
        }

        if ($request->date) {
            $query->where('date',$request->date);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date'       => 'required|date',
            'status'     => 'required|in:present,absent,late',
            'notes'      => 'nullable'
        ]);

        return Attendance::updateOrCreate(
            ['student_id'=>$data['student_id'],'date'=>$data['date']],
            ['status'=>$data['status'],'notes'=>$data['notes']]
        );
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        
        return response()->json(['message'=>'Attendance deleted']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Face;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'roll' => 'required|string',
            'face_image' => 'required|string',
        ]);

        $photoBase64 = $request->face_image;
        if (str_contains($photoBase64, ',')) {
            $photoBase64 = explode(',', $photoBase64)[1];
        }

        $student = Student::create([
            'organisation_id' => 1,
            'created_by' => auth()->id() ?? 1,
            'name' => $request->name,
            'role' => 'student',
            'roll' => $request->roll,
            'face_image' => $photoBase64,
        ]);

        Face::create([
            'student_id' => $student->id,
            'organisation_id' => 1,
            'photo' => $photoBase64,
            'class_status' => 'active',
            'action' => 'enrolled',
        ]);

        return back()->with('success', 'Face captured and saved to database!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classrooms = ClassRoom::all();
        return view('students.create', compact('classrooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:12|unique:students',
            'address' => 'nullable|string',
            'classroom_id' => 'required',
        ]);

        try {
            Student::create($request->all());

            return redirect()->route('student.index')->with('success', 'Data pelajar berjaya di simpan.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('student.create')->with('error', 'Data pelajar tidak berjaya di simpan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = ClassRoom::all();
        return view('students.edit', compact('student', 'classrooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:12|unique:students,phone,' . $student->id,
            'address' => 'nullable|string',
            'classroom_id' => 'required',
        ]);

        try {
            $student->update($validated);

            return redirect()->route('student.index')->with('success', 'Data pelajar berjaya di kemaskini.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('student.edit', $student->id)->with('error', 'Data pelajar tidak berjaya di kemaskini.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        try {
            $student->delete();

            return redirect()->route('student.index')->with('success', 'Data pelajar berjaya di padam.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('student.index')->with('error', 'Data pelajar tidak berjaya di padam.');
        }
    }
}

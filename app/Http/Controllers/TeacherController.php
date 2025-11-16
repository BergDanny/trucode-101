<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();

        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classrooms = ClassRoom::whereDoesntHave('teacher')->get();
        return view('teachers.create', compact('classrooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers',
            'phone' => 'required|string|max:15|unique:teachers',
            'addres' => 'nullable|string',
            'classroom_id' => 'required|exists:class_rooms,id|unique:teachers',
        ]);

        try {
            Teacher::create($request->all());

            return redirect()->route('teacher.index')->with('success', 'Data cikgu berjaya di simpan.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('teacher.create')->with('error', 'Data cikgu tidak berjaya di simpan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);

        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        
        $classrooms = ClassRoom::whereDoesntHave('teacher')->orWhere('id', $teacher->classroom_id)->get();

        return view('teachers.edit', compact('teacher', 'classrooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'required|string|max:15|unique:teachers,phone' . $teacher->id,
            'addres' => 'nullable|string',
            'classroom_id' => 'required|exists:class_rooms,id|unique:teachers,classroom_id,' . $teacher->id,
        ]);

        try {
            $teacher->update($request->all());

            return redirect()->route('teacher.index')->with('success', 'Data cikgu berjaya dikemaskini.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('teacher.edit', $teacher->id)->with('error', 'Data cikgu tidak berjaya dikemaskini.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

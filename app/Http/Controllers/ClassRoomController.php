<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClassRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = ClassRoom::all();
        return view('classrooms.index', compact('classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('classrooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:class_rooms',
            'name' => 'required|string|max:255',
        ]);

        try {
            ClassRoom::create($request->all());

            return redirect()->route('classroom.index')->with('success', 'Data kelas berjaya di simpan.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('classroom.create')->with('error', 'Data kelas tidak berjaya di simpan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $classroom = ClassRoom::findOrFail($id);
        return view('classrooms.show', compact('classroom'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $classroom = ClassRoom::findOrFail($id);
        return view('classrooms.edit', compact('classroom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $classroom = ClassRoom::findOrFail($id);

        $request->validate([
            'code' => 'required|string|unique:class_rooms,code,' . $classroom->id,
            'name' => 'required|string|max:255',
        ]);

        try {
            $classroom->update($request->all());

            return redirect()->route('classroom.index')->with('success', 'Data kelas berjaya di kemaskini.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('classroom.edit', $classroom->id)->with('error', 'Data kelas tidak berjaya di kemaskini.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $classroom = ClassRoom::findOrFail($id);
        
        try {
            $classroom->delete();

            return redirect()->route('classroom.index')->with('success', 'Data kelas berjaya di padam.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->route('classroom.index')->with('error', 'Data kelas tidak berjaya di padam.');
        }
    }
}

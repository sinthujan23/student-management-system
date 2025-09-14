<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\teacher;
use Illuminate\View\View;
class teachercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    {
        $teachers = teacher::all();
        return view ('teachers.index')->with('teachers', $teachers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():view
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->all();
        teacher::create($input);
        return redirect('teachers')->with('flash_message', 'teacher Addedd!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id):view
    {
        $teacher = teacher::find($id);
        return view('teachers.show')->with('teachers', $teacher);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id):view
    {
        $teacher = teacher::find($id);
        return view('teachers.edit')->with('teachers', $teacher);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):RedirectResponse
    {
        $teacher = teacher::find($id);
        $input = $request->all();
        $teacher->update($input);
        return redirect('teachers')->with('flash_message', 'teacher Updated!');  
    }
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id):RedirectResponse
    {
        teacher::destroy($id);
        return redirect('teachers')->with('flash_message', 'teacher deleted!');
    }
}

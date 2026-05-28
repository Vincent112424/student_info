<?php

namespace App\Http\Controllers;

use App\Models\StudentInfo;
use Illuminate\Http\Request;

class StudentinfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = StudentInfo::latest()->get();

        return view('layout.form', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('studentinfo.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'two_by_two_id' => ['required', 'string', 'max:255'],
            'birthdate' => ['required', 'date'],
            'email_address' => ['required', 'email', 'max:255'],
            'image' => ['required', 'image', 'max:2048'],
        ]);

        $imageFile = $request->file('image');
        $imageName = time() . '_' . $imageFile->getClientOriginalName();
        $imageFile->move(public_path('images'), $imageName);

        StudentInfo::create([
            'name' => $validated['name'],
            'two_by_two_id' => $validated['two_by_two_id'],
            'birthdate' => $validated['birthdate'],
            'email_address' => $validated['email_address'],
            'image' => $imageName,
        ]);

        return redirect()->route('studentinfo.index');
    }
}

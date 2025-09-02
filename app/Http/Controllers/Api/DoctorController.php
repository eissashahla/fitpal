<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        return Doctor::all();
    }

    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return response()->json($doctor);
    }

     public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required',
            'specialization' => 'required',
            'email'          => 'required|email|unique:doctors',
            'rating'         => 'nullable|numeric',
            'experience'     => 'nullable|string',
            'patients_count' => 'nullable|integer',
            'about'          => 'nullable|string',
        ]);
       \Log::info($request->all());


        $doctor = Doctor::create($request->all());
        return response()->json($doctor, 201);
        
    }
}
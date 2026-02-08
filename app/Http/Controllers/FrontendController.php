<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $programs = Program::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.home', [
            'programs' => $programs
        ]);
    }

    public function program()
    {
        $programs = Program::where('is_active', true)
            ->latest()
            ->paginate(6); // lebih bagus pakai pagination

        return view('frontend.program', [
            'programs' => $programs
        ]);
    }

    public function show(string $slug)
    {
        $program = Program::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.show', [
            'program' => $program
        ]);
    }
}

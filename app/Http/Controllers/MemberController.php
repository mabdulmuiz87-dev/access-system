<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class MemberController extends Controller
{
    public function index()
    {
        $activities = Activity::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('member.dashboard', compact('activities'));
    }

    public function store(Request $request)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return back();
    }
}
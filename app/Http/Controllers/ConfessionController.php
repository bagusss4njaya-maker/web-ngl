<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Confession;
use Illuminate\Support\Facades\Auth;

class ConfessionController extends Controller
{
    public function index()
    {
        $confessions = Confession::latest()->get();

        return view('user.dashboard', [
            'username' => Auth::user()->name ?? 'Anonymous User',
            'confessions' => $confessions
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'message' => 'required|string|max:250',
        ]);

        Confession::create([
            'from' => $request->from,
            'to' => $request->to,
            'message' => $request->message,
        ]);

        return redirect()->route('user.finish');
    }

    public function finish()
    {
        return view('user.finish');
    }
}

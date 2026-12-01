<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Status;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::with(['user', 'status'])
            ->orderBy('created_at', 'desc')
            ->get();

        $statuses = Status::all();

        return view('admin.index', compact('reports', 'statuses'));
    }
}

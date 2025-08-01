<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
            $users = User::all(); // atau pakai paginate jika banyak datanya
            return view('users.index', compact('users'));
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = User::select(['id', 'name', 'email']);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return '<a href="#" class="btn btn-sm btn-primary">Edit</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
         return response()->json(['message' => 'Invalid request'], 400);
    }
}

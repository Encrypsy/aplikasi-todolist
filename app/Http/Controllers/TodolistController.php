<?php

namespace App\Http\Controllers;

use App\Models\Todolist;
use Illuminate\Http\Request;

class TodolistController extends Controller
{
    public function index() {
        $data = Todolist::all();
        return view('todolist.index', compact('data'));
    }

    public function createTask(Request $request) {
        $data = $request->validate([
            'task' => 'required'
        ]);

        Todolist::create($data);
        return redirect()->route('beranda');
    }

    public function deleteTask(Todolist $id) {
        $id->delete();
        return redirect()->route('beranda');
    }
}

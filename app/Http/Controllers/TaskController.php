<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // Menampilkan semua tugas
    public function index()
    {
        $tasks = Task::all();

        return view('index', compact('tasks'));
    }

    // Menyimpan tugas baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Task::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect('/')->with(
            'success',
            'Tugas berhasil ditambahkan.'
        );
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('edit', compact('task'));
    }

    // Memperbarui tugas
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task = Task::findOrFail($id);

        $task->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/')->with(
            'success',
            'Tugas berhasil diperbarui.'
        );
    }

    // Menghapus tugas
    public function delete($id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return redirect('/')->with(
            'success',
            'Tugas berhasil dihapus.'
        );
    }
}

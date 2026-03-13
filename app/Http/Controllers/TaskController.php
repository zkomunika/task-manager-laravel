<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Tampilkan semua task
    public function index()
    {
        $tasks = Task::orderBy('deadline', 'asc')->get();

        $total   = Task::count();
        $belum   = Task::where('status', 'Belum')->count();
        $proses  = Task::where('status', 'Proses')->count();
        $selesai = Task::where('status', 'Selesai')->count();

        return view('tasks.index', compact('tasks', 'total', 'belum', 'proses', 'selesai'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('tasks.create');
    }

    // Simpan task baru
    public function store(Request $request)
    {
        $request->validate([
            'matkul'      => 'required',
            'judul_tugas' => 'required',
            'deadline'    => 'required|date',
            'status'      => 'required|in:Belum,Proses,Selesai',
        ]);

        Task::create($request->all());
        return redirect('/tasks');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    // Update task
    public function update(Request $request, $id)
    {
        $request->validate([
            'matkul'      => 'required',
            'judul_tugas' => 'required',
            'deadline'    => 'required|date',
            'status'      => 'required|in:Belum,Proses,Selesai',
        ]);

        Task::findOrFail($id)->update($request->all());
        return redirect('/tasks');
    }

    // Hapus task
    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return redirect('/tasks');
    }
}
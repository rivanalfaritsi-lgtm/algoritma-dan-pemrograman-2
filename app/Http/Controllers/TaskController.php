<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;

class TaskController extends Controller
{
    // Tampilkan semua tugas
    public function index(Request $request)
    {
        $query = Task::query();

        // Filter berdasarkan status
        if ($request->has('status')) {
            if ($request->status === 'selesai') {
                $query->where('is_completed', true);
            } elseif ($request->status === 'belum') {
                $query->where('is_completed', false);
            }
        }

        // Filter berdasarkan prioritas
        if ($request->has('priority') && $request->priority != '') {
            $query->where('priority', $request->priority);
        }

 
        // Urutkan berdasarkan deadline terdekat
        $tasks = $query->orderBy('deadline', 'asc')->get();

        // Hitung statistik
      $stats = [
        'total' => Task::count(),
        'selesai' => Task::where('is_completed', '=', true)->count(),
        'belum' => Task::where('is_completed', '=', false)->count(),
        'terlambat' => Task::where('is_completed', false)->where('deadline', '<', now())->count(),
];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    // Form tambah tugas
    public function create()
    {
        return view('tasks.create');
    }

    // Simpan tugas baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'required|string|max:100',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'deadline' => 'required|date|after:now',
        ], [
            'title.required' => 'Judul tugas wajib diisi',
            'subject.required' => 'Mata pelajaran wajib diisi',
            'deadline.required' => 'Tenggat waktu wajib diisi',
            'deadline.after' => 'Tenggat waktu harus di masa depan',
        ]);

        Task::create($request->all());

        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil ditambahkan!');
    }

    // Form edit tugas
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // Update tugas
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'required|string|max:100',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'deadline' => 'required|date',
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil diperbarui!');
    }

    // Toggle status selesai/belum
    public function toggleStatus(Task $task)
    {
        $task->update(['is_completed' => !$task->is_completed]);

        $status = $task->is_completed ? 'diselesaikan' : 'dibuka kembali';
        return redirect()->route('tasks.index')
                         ->with('success', "Tugas berhasil {$status}!");
    }

    // Hapus tugas
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil dihapus!');
    }
}
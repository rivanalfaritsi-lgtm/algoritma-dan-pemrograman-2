@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">
        <i class="fas fa-tasks mr-2"></i>Daftar Tugas
    </h1>

    <!-- Statistik -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500 text-sm">Total Tugas</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500 text-sm">Belum Selesai</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['belum'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500 text-sm">Sudah Selesai</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['selesai'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <p class="text-gray-500 text-sm">Terlambat</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['terlambat'] }}</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap gap-4">
            <select name="status" class="border rounded px-3 py-2">
                <option value="">Semua Status</option>
                <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Selesai</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Sudah Selesai</option>
            </select>
            <select name="priority" class="border rounded px-3 py-2">
                <option value="">Semua Prioritas</option>
                <option value="tinggi" {{ request('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                <option value="sedang" {{ request('priority') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="rendah" {{ request('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            <a href="{{ route('tasks.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                Reset
            </a>
        </form>
    </div>
</div>

<!-- Daftar Tugas -->
@if($tasks->isEmpty())
    <div class="bg-white p-8 rounded-lg shadow text-center">
        <i class="fas fa-clipboard-list text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg">Belum ada tugas.</p>
        <a href="{{ route('tasks.create') }}" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            Tambah Tugas Pertama
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($tasks as $task)
            @php
                $isOverdue = $task->isOverdue();
                $isNearDeadline = $task->isNearDeadline();
                $cardClass = $task->is_completed ? 'border-l-green-500 bg-green-50' : 
                             ($isOverdue ? 'border-l-red-500 bg-red-50' : 
                             ($isNearDeadline ? 'border-l-yellow-500 bg-yellow-50' : 'border-l-blue-500'));
            @endphp

            <div class="bg-white rounded-lg shadow border-l-4 {{ $cardClass }} p-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <!-- Toggle Checkbox -->
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-2xl">
                                    @if($task->is_completed)
                                        <i class="fas fa-check-circle text-green-500"></i>
                                    @else
                                        <i class="far fa-circle text-gray-400 hover:text-blue-500"></i>
                                    @endif
                                </button>
                            </form>

                            <h3 class="text-lg font-semibold {{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                {{ $task->title }}
                            </h3>

                            <!-- Badge Prioritas -->
                            @php
                                $priorityColors = [
                                    'tinggi' => 'bg-red-100 text-red-800',
                                    'sedang' => 'bg-yellow-100 text-yellow-800',
                                    'rendah' => 'bg-green-100 text-green-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs rounded {{ $priorityColors[$task->priority] }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>

                        <div class="ml-10">
                            <p class="text-sm text-gray-600 mb-2">
                                <i class="fas fa-book mr-1"></i>{{ $task->subject }}
                            </p>

                            @if($task->description)
                                <p class="text-gray-500 text-sm mb-2">{{ $task->description }}</p>
                            @endif

                            <div class="flex flex-wrap gap-4 text-sm">
                                <span class="{{ $isOverdue ? 'text-red-600 font-bold' : ($isNearDeadline ? 'text-yellow-600 font-bold' : 'text-gray-500') }}">
                                    <i class="fas fa-clock mr-1"></i>
                                    Deadline: {{ $task->deadline->format('d M Y, H:i') }}
                                    @if($isOverdue && !$task->is_completed)
                                        <span class="ml-2 bg-red-600 text-white px-2 py-1 rounded text-xs">TERLAMBAT!</span>
                                    @elseif($isNearDeadline)
                                        <span class="ml-2 bg-yellow-500 text-white px-2 py-1 rounded text-xs">SEGERA!</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex gap-2 mt-4 md:mt-0">
                        <a href="{{ route('tasks.edit', $task) }}" 
                           class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

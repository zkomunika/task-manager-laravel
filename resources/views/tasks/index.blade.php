<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 40px; }
        h2 { color: #333; }
        a { text-decoration: none; }
        .btn { padding: 8px 12px; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background-color: #4e73df; color: white; }
        .btn-success { background-color: #1cc88a; color: white; }
        .btn-warning { background-color: #f6c23e; color: black; }
        .btn-danger { background-color: #e74a3b; color: white; }
        .container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 1400px; margin: 0 auto; }
        .card-container { display: flex; gap: 15px; margin-bottom: 20px; }
        .card { flex: 1; padding: 15px; border-radius: 8px; color: white; text-align: center; }
        .total { background: #4e73df; }
        .belum { background: #e74a3b; }
        .proses { background: #f6c23e; color: black; }
        .selesai { background: #1cc88a; }
        .filter-form { display: flex; gap: 8px; margin-bottom: 20px; align-items: center; }
        .filter-form input, .filter-form select { padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th { background-color: #4e73df; color: white; padding: 12px; text-align: left; }
        table td { padding: 12px; border-bottom: 1px solid #ddd; }
        table tr:hover { background-color: #f2f2f2; }
    </style>
</head>
<body>
<div class="container">

    <h2>📚 Task Manager Mahasiswa</h2>

    {{-- STATISTIK --}}
    <div class="card-container">
        <div class="card total"><h3>Total</h3><h2>{{ $total }}</h2></div>
        <div class="card belum"><h3>Belum</h3><h2>{{ $belum }}</h2></div>
        <div class="card proses"><h3>Proses</h3><h2>{{ $proses }}</h2></div>
        <div class="card selesai"><h3>Selesai</h3><h2>{{ $selesai }}</h2></div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="/tasks" class="filter-form">
        <input type="text" name="search" placeholder="Cari tugas..."
            value="{{ request('search') }}">
        <select name="status">
            <option value="">Semua Status</option>
            <option value="Belum" {{ request('status') == 'Belum' ? 'selected' : '' }}>Belum</option>
            <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="/tasks" class="btn btn-danger">Reset</a>
    </form>

    <a href="/tasks/create" class="btn btn-success">+ Tambah Tugas</a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Mata Kuliah</th>
            <th>Judul Tugas</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse($tasks as $task)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $task->matkul }}</td>
            <td>{{ $task->judul_tugas }}</td>
            <td>
                @if($task->deadline < date('Y-m-d') && $task->status != 'Selesai')
                    <span style="color:red;font-weight:bold;">{{ $task->deadline }} (Terlambat)</span>
                @else
                    {{ $task->deadline }}
                @endif
            </td>
            <td>
                @if($task->status == 'Belum')
                    <span style="color:white;background:red;padding:4px 8px;border-radius:5px;">Belum</span>
                @elseif($task->status == 'Proses')
                    <span style="color:black;background:yellow;padding:4px 8px;border-radius:5px;">Proses</span>
                @else
                    <span style="color:white;background:green;padding:4px 8px;border-radius:5px;">Selesai</span>
                @endif
            </td>
            <td>
                <a href="/tasks/{{ $task->id }}/edit" class="btn btn-warning">Edit</a>
                <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">Belum ada tugas.</td>
        </tr>
        @endforelse
    </table>

</div>
</body>
</html>
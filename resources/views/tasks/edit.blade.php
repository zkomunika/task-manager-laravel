<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 40px; }
        .container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
        h2 { color: #333; }
        label { font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin: 6px 0 16px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-primary { background-color: #4e73df; color: white; }
        .btn-danger { background-color: #e74a3b; color: white; }
        .error { color: red; font-size: 13px; margin-top: -12px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">

    <h2>✏️ Edit Tugas</h2>

    <form method="POST" action="/tasks/{{ $task->id }}">
        @csrf
        @method('PUT')

        <label>Mata Kuliah:</label>
        <input type="text" name="matkul"
            value="{{ old('matkul', $task->matkul) }}" required>
        @error('matkul') <div class="error">{{ $message }}</div> @enderror

        <label>Judul Tugas:</label>
        <input type="text" name="judul_tugas"
            value="{{ old('judul_tugas', $task->judul_tugas) }}" required>
        @error('judul_tugas') <div class="error">{{ $message }}</div> @enderror

        <label>Deadline:</label>
        <input type="date" name="deadline"
            value="{{ old('deadline', $task->deadline) }}" required>
        @error('deadline') <div class="error">{{ $message }}</div> @enderror

        <label>Status:</label>
        <select name="status">
            <option value="Belum" {{ old('status', $task->status) == 'Belum' ? 'selected' : '' }}>Belum</option>
            <option value="Proses" {{ old('status', $task->status) == 'Proses' ? 'selected' : '' }}>Proses</option>
            <option value="Selesai" {{ old('status', $task->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/tasks" class="btn btn-danger">Batal</a>
    </form>

</div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tugas</title>
</head>
<body>
    <h1>Tambah Tugas Baru</h1>
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <p>
            <label>Judul Tugas:</label><br>
            <input type="text" name="judul_tugas" required>
        </p>
        <p>
            <label>Mata Kuliah:</label><br>
            <input type="text" name="mata_kuliah" required>
        </p>
        <p>
            <label>Deadline:</label><br>
            <input type="date" name="deadline" required>
        </p>
        <button type="submit">Simpan Tugas</button>
        <a href="{{ route('tasks.index') }}">Batal</a>
    </form>
</body>
</html>


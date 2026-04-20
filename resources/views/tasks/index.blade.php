<!DOCTYPE html>
<html>
<head>
    <title>CRUD Tugas Aini</title>
</head>
<body>
    <h1>Daftar Tugas Kuliah - Hurul Aini</h1>
    <a href="{{ route('tasks.create') }}">Tambah Tugas Baru</a>
    <hr>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Judul Tugas</th>
                <th>Mata Kuliah</th>
                <th>Deadline</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $t)
            <tr>
                <td>{{ $t->judul_tugas }}</td>
                <td>{{ $t->mata_kuliah }}</td>
                <td>{{ $t->deadline }}</td>
                <td>
                    <a href="{{ route('tasks.edit', $t->id) }}">Edit</a> | 
                    <form action="{{ route('tasks.destroy', $t->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


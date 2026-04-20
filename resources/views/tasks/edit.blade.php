 <h1>Edit Tugas</h1>
<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Judul Tugas:</label><br>
    <input type="text" name="judul_tugas" value="{{ $task->judul_tugas }}" required><br><br>
    
    <label>Mata Kuliah:</label><br>
    <input type="text" name="mata_kuliah" value="{{ $task->mata_kuliah }}" required><br><br>
    
    <label>Deadline:</label><br>
    <input type="date" name="deadline" value="{{ $task->deadline }}" required><br><br>
    
    <button type="submit">Update Tugas</button>
    <a href="{{ route('tasks.index') }}">Kembali</a>
</form>
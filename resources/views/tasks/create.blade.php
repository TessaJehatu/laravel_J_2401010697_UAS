@extends('layouts.app')

@section('content')
<h3>Tambah Tugas</h3>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    
    <div class="mb-3">
        <label>Nama Matkul</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Deadline</label>
        <input type="date" name="deadline" class="form-control">
    </div>

    <div class="mb-3">
        <label>Prioritas</label>
        <select name="priority" class="form-control">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
        </select>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
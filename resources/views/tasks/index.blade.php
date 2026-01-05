@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Daftar Tugas</h3>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            + Tambah Tugas
        </a>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Matkul</th>
                    <th>Deadline</th>
                    <th>Prioritas</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $task->title }}</td>
                        <td class="text-center">
                            {{ $task->deadline ?? '-' }}
                        </td>
                        <td class="text-center">
                            {{ ucfirst($task->priority) }}
                        </td>
                        {{-- AKSI --}}
                        <td class="text-center">
                            <a href="{{ route('tasks.edit', $task->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('tasks.destroy', $task->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Tidak ada data tugas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $tasks->links() }}
    </div>

</div>
@endsection

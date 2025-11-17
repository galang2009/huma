@extends('layout.app')
@section('content')
<div class="container mt-5">
    <h2>Daftar majors</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('majors.create') }}" class="btn btn-primary mb-3">Tambah Major</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Major</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($majors as $major)
            <tr>
                <td>{{ $major->id }}</td>
                <td>{{ $major->major_name }}</td>
                <td>
                    <a href="{{ route('majors.edit', $major->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('majors.destroy', $major->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin dihapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


@endsection

@extends('layout.app')
@section('content')
<div class="container mt-5">
    <h2>Tambah major</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('majors.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="major_name" class="form-label">Nama Major</label>
            <input type="text" name="major_name" class="form-control" id="major_name" value="{{ old('major_name') }}">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('majors.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
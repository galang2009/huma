@extends('layout.app')
@section('content')

<div class="container mt-5">
    <h2>Edit major</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('majors.update', $majors->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="major_name" class="form-label">Nama Major</label>
            <input type="text" name="major_name" class="form-control" id="major_name" value="{{ old('major_name', $majors->major_name) }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('majors.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
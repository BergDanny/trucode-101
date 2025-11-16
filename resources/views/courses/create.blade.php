@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Tambah Kelas Baharu</h3>

        @if ($message = Session::get('error'))
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @endif

        <form action="{{ route('classroom.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Kod</label>
                <input type="text" name="code" class="form-control" value="{{ old('code') }}">
                @error('code')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('classroom.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection

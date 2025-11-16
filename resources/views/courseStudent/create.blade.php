@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Tambah Data Baharu</h3>

        @if ($message = Session::get('error'))
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @endif

        <form action="{{ route('courseStudent.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Subjek</label>
                {{-- <input type="text" name="code" class="form-control" value="{{ old('code') }}"> --}}
                <select name="course_id" class="form-control">
                    <option value="">-- Pilih Subjek --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                    @endforeach
                </select>
                @error('course_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Pelajar</label>
                {{-- <input type="text" name="code" class="form-control" value="{{ old('code') }}"> --}}
                <select name="student_id" class="form-control">
                    <option value="">-- Pilih Pelajar --</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                    @endforeach
                </select>
                @error('student_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Gred</label>
                <input type="text" name="grade" class="form-control" value="{{ old('grade') }}">
                @error('grade')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('courseStudent.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection

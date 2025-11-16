@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Kemaskini Data Cikgu</h3>

        @if ($message = Session::get('error'))
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @endif

        {{-- {{ dd($classrooms) }} --}}
        <form action="{{ route('teacher.update', $teacher->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') ?? $teacher->email }}">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Emel</label>
                <input type="text" name="email" class="form-control" value="{{ old('email') ?? $teacher->email }}">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>No. Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') ?? $teacher->email }}">
                @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <select name="classroom_id" id="classroom_id" class="form-control">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classrooms as $classroom)
                        <option {{ $teacher->classroom_id == $classroom->id ? 'selected' : '' }} value="{{ $classroom->id }}">{{ $classroom->code }} - {{ $classroom->name }}</option>
                    @endforeach
                </select>
                @error('classroom_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address') ?? $teacher->email }}</textarea>
                @error('address')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('teacher.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection

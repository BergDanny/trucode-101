@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Senarai Subjek Sekolah Trucode</h3>

            <a href="{{ route('course.create') }}" class="btn btn-primary mb-3">+ Tambah Subjek</a>
        </div>


        @if ($message = Session::get('success'))
            <div class="alert alert-success" role="alert">
                {{ $message }}
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @endif

        <table class="table table-bordered table-striped align-middle">
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Kod</th>
                    <th>Nama</th>
                    <th>Penerangan</th>
                    <th>Jam Kredit</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td class="text-center">{{ $course->id }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->description }}</td>
                        <td>{{ $course->credit_hours }}</td>
                        <td class="text-center">
                            <a href="{{ route('course.show', $course->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('course.edit', $course->id) }}" class="btn btn-warning btn-sm">Kemaskini</a>

                            <form action="{{ route('course.destroy', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Padam maklumat subjek?')">Padam</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Tiada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Senarai Pelajar dan Subjek Sekolah Trucode</h3>

            <a href="{{ route('courseStudent.create') }}" class="btn btn-primary mb-3">+ Tambah Data</a>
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
                    <th>Nama</th>
                    <th>Subjek</th>
                    <th>Gred</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courseStudents as $courseStudent)
                    <tr>
                        <td class="text-center">{{ $courseStudent->id }}</td>
                        <td>{{ $courseStudent->student->name }}</td>
                        <td>{{ $courseStudent->course->name }}</td>
                        <td>{{ $courseStudent->grade }}</td>
                        <td class="text-center">
                            <a href="{{ route('courseStudent.show', $courseStudent->id) }}"
                                class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('courseStudent.edit', $courseStudent->id) }}"
                                class="btn btn-warning btn-sm">Kemaskini</a>

                            <form action="{{ route('courseStudent.destroy', $courseStudent->id) }}" method="POST"
                                class="d-inline">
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

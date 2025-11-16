@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Kelas Sekolah Trucode</h3>
            <a href="{{ route('classroom.index') }}" class="btn btn-danger">Kembali</a>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Kod</th>
                    <th>Nama</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">{{ $classroom->id }}</td>
                    <td>{{ $classroom->code }}</td>
                    <td>{{ $classroom->name }}</td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
            <h3>Senarai Pelajar Kelas {{ $classroom->name }}</h3>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No. Telefon</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classroom->students as $student)
                    <tr>
                        <td class="text-center">{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Tiada Pelajar di dal kelas ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

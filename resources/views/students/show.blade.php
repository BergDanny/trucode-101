@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Pelajar Sekolah Trucode</h3>
            <a href="{{ route('student.index') }}" class="btn btn-danger">Kembali</a>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No. Telefon</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->address }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection

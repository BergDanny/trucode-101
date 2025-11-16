@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Senarai Pelajar Sekolah Trucode</h3>

            <a href="{{ route('student.create') }}" class="btn btn-primary mb-3">+ Tambah Pelajar</a>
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

        {{-- {{ dd($students) }} --}}
        <table class="table table-bordered table-striped align-middle">
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No. Telefon</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="text-center">{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->classroom->name }}</td>
                        <td>{{ $student->address }}</td>
                        <td class="text-center">
                            <a href="{{ route('student.show', $student->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning btn-sm">Kemaskini</a>

                            <form action="{{ route('student.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Padam maklumat pelajar?')">Padam</button>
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
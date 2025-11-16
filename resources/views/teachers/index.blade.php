@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Senarai Cikgu Sekolah Trucode</h3>

            <a href="{{ route('teacher.create') }}" class="btn btn-primary mb-3">+ Tambah Pelajar</a>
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

        {{-- {{ dd($teachers) }} --}}
        <table class="table table-bordered table-striped align-middle">
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kelas</th>
                    <th>No. Telefon</th>
                    <th>Alamat</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td class="text-center">{{ $teacher->id }}</td>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->classroom->name }}</td>
                        <td>{{ $teacher->phone }}</td>
                        <td>{{ $teacher->address }}</td>
                        <td class="text-center">
                            <a href="{{ route('teacher.show', $teacher->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('teacher.edit', $teacher->id) }}" class="btn btn-warning btn-sm">Kemaskini</a>

                            <form action="{{ route('teacher.destroy', $teacher->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Padam maklumat pelajar?')">Padam</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Tiada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
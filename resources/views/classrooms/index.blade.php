@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Senarai Pelajar Sekolah Trucode</h3>

            <a href="{{ route('classroom.create') }}" class="btn btn-primary mb-3">+ Tambah Kelas</a>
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
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classrooms as $classroom)
                    <tr>
                        <td class="text-center">{{ $classroom->id }}</td>
                        <td>{{ $classroom->code }}</td>
                        <td>{{ $classroom->name }}</td>
                        <td class="text-center">
                            <a href="{{ route('classroom.show', $classroom->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('classroom.edit', $classroom->id) }}" class="btn btn-warning btn-sm">Kemaskini</a>

                            <form action="{{ route('classroom.destroy', $classroom->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Padam maklumat kelas?')">Padam</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Tiada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
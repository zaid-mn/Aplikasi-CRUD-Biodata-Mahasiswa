@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        {{ __('Daftar Mahasiswa') }}
                        <a href="{{ route('students.create') }}" class="btn btn-light btn-sm text-primary fw-bold">Tambah
                            Mahasiswa</a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>NIM</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Email</th>
                                        <th>No. HP</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($students as $student)
                                        <tr>
                                            <td>{{ $student->nim }}</td>
                                            <td>
                                                @if($student->photo)
                                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto" width="50"
                                                        class="img-thumbnail">
                                                @else
                                                    <span class="text-muted">Tidak ada foto</span>
                                                @endif
                                            </td>
                                            <td>{{ $student->name }}</td>
                                            <td>{{ $student->major }}</td>
                                            <td>{{ $student->email }}</td>
                                            <td>{{ $student->phone }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('students.show', $student) }}"
                                                        class="btn btn-info btn-sm text-white">Lihat</a>
                                                    <a href="{{ route('students.edit', $student) }}"
                                                        class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('students.destroy', $student) }}" method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada data mahasiswa.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
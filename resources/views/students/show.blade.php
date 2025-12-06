@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Detail Mahasiswa') }}</div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Foto Profil') }}</label>
                            <div class="col-md-6">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto" width="150"
                                        class="img-thumbnail">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('NIM') }}</label>
                            <div class="col-md-6">
                                {{ $student->nim }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Nama Lengkap') }}</label>
                            <div class="col-md-6">
                                {{ $student->name }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Jurusan') }}</label>
                            <div class="col-md-6">
                                {{ $student->major }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Tempat Lahir') }}</label>
                            <div class="col-md-6">
                                {{ $student->place_of_birth ?? '-' }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Tanggal Lahir') }}</label>
                            <div class="col-md-6">
                                {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : '-' }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('No. Telepon') }}</label>
                            <div class="col-md-6">
                                {{ $student->phone ?? '-' }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Email') }}</label>
                            <div class="col-md-6">
                                {{ $student->email }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 text-md-end fw-bold">{{ __('Alamat') }}</label>
                            <div class="col-md-6">
                                {{ $student->address ?? '-' }}
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
                                <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
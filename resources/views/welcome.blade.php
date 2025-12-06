@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Selamat Datang') }}</div>

                    <div class="card-body text-center">
                        <h1>Sistem Biodata Mahasiswa</h1>
                        <p class="lead">Kelola informasi mahasiswa dengan mudah.</p>

                        <div class="mt-4">
                            @auth
                                <a href="{{ route('students.index') }}" class="btn btn-primary btn-lg">Lihat Daftar
                                    Mahasiswa</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">Masuk</a>
                                <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">Daftar</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Halaman Mahasiswa')

@section('content')
     
    @auth
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <p class="mb-3">Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4">Dashboard Data Mahasiswa</h2>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">NIM</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Prodi</th>
                                    <th scope="col">SKS</th>
                                    <th scope="col">IPK</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Kategori</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa as $mhs)
                                    <tr>
                                        <td>{{ $mhs['nim'] }}</td>
                                        <td>
                                            {{ $mhs['nama'] }}
                                            @if ($mhs['ipk'] > 3.50)
                                                ⭐
                                            @endif
                                        </td>
                                        <td>{{ $mhs['prodi'] }}</td>
                                        <td>{{ $mhs['sks'] }}</td>
                                        <td>{{ number_format($mhs['ipk'], 2) }}</td>
                                        
                                        <td>
                                            @if ($mhs['sks'] < 144)
                                                <span class="badge rounded-pill bg-danger px-2 py-1">Belum Lulus</span>
                                            @else
                                                <span class="badge rounded-pill bg-success px-2 py-1">Lulus</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($mhs['sks'] < 80)
                                                <span class="badge rounded-pill bg-info text-white px-2 py-1">Mahasiswa Baru</span>
                                            @elseif ($mhs['sks'] < 140)
                                                <span class="badge rounded-pill bg-warning text-dark px-2 py-1">Mahasiswa Madya</span>
                                            @else
                                                <span class="badge rounded-pill bg-primary text-white px-2 py-1">Mahasiswa Akhir</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @else
        <h2 class="mb-4">Daftar Mahasiswa</h2>
        <p>
            Silakan <a href="{{ route('login') }}" class="alert-link">login</a> untuk melihat data.
        </p>
    @endauth

@endsection

@extends('layouts.master')

@section('content')
    <h2>Selamat Datang!</h2>

    <h2>
        Perkenalkan saya {{ $nama }},
        dari kelas {{ $kelas }}
        dengan NIM {{ $nim }}
    </h2>
@endsection
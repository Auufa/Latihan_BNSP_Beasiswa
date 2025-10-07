@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Daftar Pendaftar Beasiswa</h3>
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Semester</th>
                <th>IPK</th>
                <th>Pilihan Beasiswa</th>
                <th>Berkas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->Nama }}</td>
                    <td>{{ $d->Email }}</td>
                    <td>{{ $d->Nomor_Hp }}</td>
                    <td>{{ $d->Semester_Ini }}</td>
                    <td>{{ $d->Ipk_Terakhir }}</td>
                    <td>{{ $d->Pilihan_Beasiswa }}</td>
                    <td><a href="{{ asset('uploads/' . $d->Berkas) }}" target="_blank">Lihat</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada pendaftar</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@extends('backend.dashboard.index')

@section('title','Data Jabatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Data Jabatan</h4>
    <a href="{{ route('position_create') }}" class="btn btn-primary btn-sm">+ Tambah Jabatan</a>
</div>
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <table class="table table-stripped table-bordered">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody> {{-- <-- TAMBAHKAN BAGIAN INI --}}
                @forelse($positions as $row)
                <tr>
                    <td>{{ $row -> id }}</td>
                    <td>{{ $row -> nama_jabatan }}</td>
                    <td>{{ $row -> formatted_gaji_pokok }}</td>
                    <td>
                        <a href="" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('position_delete',$row->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                        </form>

                    </td>
                    @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data jabatan</td>
                </tr>
                @endforelse
            </tbody> {{-- <-- SAMPAI SINI --}}
        </table>
    </div>
</div>
@endsection
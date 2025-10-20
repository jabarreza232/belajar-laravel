@extends('backend.dashboard.index')

@section('title','Data Pegawai')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Data Pegawai</h4>
    <a href="{{ route('emp_create') }}" class="btn btn-primary btn-sm">+ Tambah Pegawai</a>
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
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Jabatan</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody> {{-- <-- TAMBAHKAN BAGIAN INI --}}
                @forelse($emp as $row)
                <tr>
                    <td>{{ $row -> id_emp }}</td>
                    <td>{{ $row -> nama }}</td>
                    <td>{{ $row -> email }}</td>
                    <td>{{ $row -> alamat }}</td>
                    <td>{{ $row -> jabatan_id }}</td>
                    <td>
                        <a href="" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('emp_delete',$row->id_emp) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                        </form>

                    </td>
                    @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data pegawai</td>
                </tr>
                @endforelse
            </tbody> {{-- <-- SAMPAI SINI --}}
        </table>
    </div>
</div>
@endsection
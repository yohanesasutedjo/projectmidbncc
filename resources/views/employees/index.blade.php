@extends('layouts.app')

@section('title', 'Daftar Karyawan')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
        <h5 class="mb-0"><i class="bi bi-table me-2"></i>Daftar Karyawan</h5>
        <a href="{{ route('employees.create') }}" class="btn btn-light btn-sm fw-semibold">
            <i class="bi bi-plus-circle me-1"></i>Tambah Karyawan
        </a>
    </div>
    <div class="card-body p-0">
        @if($employees->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Belum ada data karyawan.</p>
                <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Sekarang
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width:50px">#</th>
                            <th>Nama</th>
                            <th>Umur</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th class="text-center pe-4" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $i => $employee)
                        <tr>
                            <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $employee->nama }}</td>
                            <td>
                                <span class="badge bg-secondary badge-umur">{{ $employee->umur }} thn</span>
                            </td>
                            <td>{{ $employee->alamat }}</td>
                            <td><i class="bi bi-telephone-fill text-success me-1"></i>{{ $employee->no_telp }}</td>
                            <td class="text-center pe-4">
                                <a href="{{ route('employees.edit', $employee) }}"
                                   class="btn btn-warning btn-sm me-1" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('employees.destroy', $employee) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus karyawan {{ $employee->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted text-end small">
                Total: {{ $employees->count() }} karyawan
            </div>
        @endif
    </div>
</div>
@endsection

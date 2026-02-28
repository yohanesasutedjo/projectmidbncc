@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Tambah Karyawan Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('employees.store') }}" method="POST" novalidate>
                    @csrf
                    @include('employees._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

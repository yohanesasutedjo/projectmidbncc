@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-warning py-3">
                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Karyawan</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('employees.update', $employee) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    @include('employees._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">
                            <i class="bi bi-arrow-clockwise me-1"></i>Perbarui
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

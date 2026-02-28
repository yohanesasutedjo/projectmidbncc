{{-- Nama --}}
<div class="mb-3">
    <label for="nama" class="form-label fw-semibold">Nama Karyawan</label>
    <input type="text" name="nama" id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $employee->nama ?? '') }}"
           placeholder="Minimal 5, maksimal 20 karakter">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">5 – 20 karakter</div>
</div>

{{-- Umur --}}
<div class="mb-3">
    <label for="umur" class="form-label fw-semibold">Umur</label>
    <input type="number" name="umur" id="umur"
           class="form-control @error('umur') is-invalid @enderror"
           value="{{ old('umur', $employee->umur ?? '') }}"
           placeholder="Minimal 21 tahun" min="21">
    @error('umur')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Harus lebih besar dari 20 tahun</div>
</div>

{{-- Alamat --}}
<div class="mb-3">
    <label for="alamat" class="form-label fw-semibold">Alamat</label>
    <textarea name="alamat" id="alamat" rows="3"
              class="form-control @error('alamat') is-invalid @enderror"
              placeholder="Minimal 10, maksimal 40 karakter">{{ old('alamat', $employee->alamat ?? '') }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">10 – 40 karakter</div>
</div>

{{-- No Telp --}}
<div class="mb-3">
    <label for="no_telp" class="form-label fw-semibold">Nomor Telepon</label>
    <input type="text" name="no_telp" id="no_telp"
           class="form-control @error('no_telp') is-invalid @enderror"
           value="{{ old('no_telp', $employee->no_telp ?? '') }}"
           placeholder="08xxxxxxxx (9 – 12 karakter)">
    @error('no_telp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">9 – 12 karakter, dimulai dari 08</div>
</div>

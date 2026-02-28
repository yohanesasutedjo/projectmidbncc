<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'    => ['required', 'min:5', 'max:20'],
            'umur'    => ['required', 'integer', 'min:21'],
            'alamat'  => ['required', 'min:10', 'max:40'],
            'no_telp' => ['required', 'min:9', 'max:12', 'regex:/^08\d+$/'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required'    => 'Nama karyawan wajib diisi.',
            'nama.min'         => 'Nama karyawan minimal 5 karakter.',
            'nama.max'         => 'Nama karyawan maksimal 20 karakter.',
            'umur.required'    => 'Umur karyawan wajib diisi.',
            'umur.integer'     => 'Umur harus berupa angka.',
            'umur.min'         => 'Umur karyawan harus lebih besar dari 20 tahun.',
            'alamat.required'  => 'Alamat karyawan wajib diisi.',
            'alamat.min'       => 'Alamat karyawan minimal 10 karakter.',
            'alamat.max'       => 'Alamat karyawan maksimal 40 karakter.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.min'      => 'Nomor telepon minimal 9 karakter.',
            'no_telp.max'      => 'Nomor telepon maksimal 12 karakter.',
            'no_telp.regex'    => 'Nomor telepon harus dimulai dari 08.',
        ];
    }

    //daftar karyawan
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    //Form tambah karyawan
    public function create()
    {
        return view('employees.create');
    }

    //Simpan karyawan baru
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan!');
    }

    //Form edit karyawan
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    //Perbarui data karyawan
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    //Hapus karyawan
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil dihapus!');
    }
}

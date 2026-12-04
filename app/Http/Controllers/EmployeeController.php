<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class EmployeeController extends Controller
{
    // Menampilkan daftar karyawan
    public function index()
    {
        $employees = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('employees.index', compact('employees'));
    }

    // Membuat akun karyawan
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                'unique:users,email'
            ],
            'password' => [
                'required', 'confirmed', Password::min(10)
            ],
        ]);

        $employee = new User();
        $employee->name = $data['name'];
        $employee->email = $data['email'];
        $employee->role = 'employee';
        $employee->password = Hash::make($data['password']);
        $employee->save();

        return redirect()->route('employees.index')
            ->with('success', 'Akun karyawan berhasil dibuat!');
    }

    // Mengedit nama dan email
    public function update(Request $request, User $employee)
    {
        abort_unless($employee->role === 'employee', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')
                    ->ignore($employee->id),
            ],
        ]);

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    // Mengganti password karyawan
    public function resetPassword(Request $request, User $employee)
    {
        abort_unless($employee->role === 'employee', 403);

        $data = $request->validate([
            'password' => [
                'required', 'confirmed', Password::min(10)
            ],
        ]);

        $employee->password = Hash::make($data['password']);
        $employee->save();

        return redirect()->route('employees.index')
            ->with('success', 'Password karyawan berhasil direset!');
    }

    // Menghapus akun karyawan
    public function destroy(User $employee)
    {
        abort_unless($employee->role === 'employee', 403);

        // Mencegah transaksi konten ikut terhapus
        if (DB::table('contents')
            ->where('user_id', $employee->id)
            ->exists()) {

            return redirect()->route('employees.index')
                ->with('error',
                    'Akun tidak bisa dihapus karena masih memiliki konten.');
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Akun karyawan berhasil dihapus!');
    }
}

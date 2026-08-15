<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SeksiController extends Controller
{
    public function index()
    {
        $role = Role::where('role_name', 'Seksi')->first();
        $users = User::where('role_id', $role->role_id)->get();
        return view('admin.index_seksi', compact('users'));
    }

    public function store(Request $request)
    {
        $role = Role::where('role_name', 'Seksi')->first();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:user',
            'password' => 'required|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            // Generate user_id USRxxx
            $lastUser = User::orderBy('user_id', 'desc')->first();
            $lastNumber = $lastUser ? (int) substr($lastUser->user_id, 3) : 0;
            $newUserId = 'USR' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

            User::create([
                'user_id' => $newUserId,
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $role->role_id,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Akun Seksi berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal menambahkan akun Seksi: ' . $e->getMessage()])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:user,email,' . $id . ',user_id',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Akun Seksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Akun Seksi berhasil dihapus');
    }
}

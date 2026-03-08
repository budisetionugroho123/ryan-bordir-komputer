<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:admin,operator',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = $validated['password'];

        User::create($validated);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,operator',
            'password' => 'nullable|string|min:6',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = $validated['password'];
        }

        $user->update($validated);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->withErrors('Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function dataOperator(\Illuminate\Http\Request $request)
    {
        if ($request->ajax()) {
            $data = User::select('*')->orderBy('created_at', 'desc');
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<button class="btn btn-sm btn-secondary" onclick="editOperator('.$row->id.', \''.addslashes($row->name).'\', \''.addslashes($row->email).'\', \''.addslashes($row->role).'\')" style="padding: 4px 8px;">Ubah</button>';
                    if ($row->id !== auth()->id()) {
                        $btn .= ' <form id="del-form-'.$row->id.'" action="'.route('operator.destroy', $row->id).'" method="POST" style="display:none;">
                            '.csrf_field().'
                            '.method_field('DELETE').'
                        </form>
                        <button type="button" class="btn btn-sm" onclick="confirmDelete('.$row->id.', \''.addslashes($row->name).'\')" style="padding: 4px 8px; background: #fee2e2; color: #991b1b; border: 1.5px solid #fecaca;">Hapus</button>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }
}

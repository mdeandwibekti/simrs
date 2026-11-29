<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    private array $roles = [
        'administrasi',
        'administrasi_rawat_inap',
        'dokter',
        'dokter_rawat_inap',
        'perawat',
        'perawat_rawat_inap',
        'dokter_igd',
        'perawat_igd',
        'farmasi',
        'kasir',
    ];

    private array $specializations = [
        'umum',
        'anak',
        'penyakit-dalam',
        'bedah',
        'jantung',
        'mata',
        'gigi',
        'kandungan',
    ];

    public function index(Request $request)
    {
        $query = User::query()
            ->whereIn('role', $this->roles);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, $this->roles, true)) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => $this->roles,
        ]);
    }

    public function create()
    {
        return view('admin.users.create', [
            'roles' => $this->roles,
            'specializations' => $this->specializations,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in($this->roles)],
            'specialization' => [
                Rule::requiredIf($request->role === 'dokter'),
                'nullable',
                Rule::in($this->specializations),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'specialization.required' => 'Spesialisasi wajib dipilih untuk dokter poli.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'role' => $validated['role'],
            'specialization' => $validated['role'] === 'dokter'
                ? $validated['specialization']
                : null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun petugas berhasil dibuat.');
    }

    public function edit(User $user)
    {
        abort_unless(in_array($user->role, $this->roles, true), 404);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->roles,
            'specializations' => $this->specializations,
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless(in_array($user->role, $this->roles, true), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in($this->roles)],
            'specialization' => [
                Rule::requiredIf($request->role === 'dokter'),
                'nullable',
                Rule::in($this->specializations),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'specialization.required' => 'Spesialisasi wajib dipilih untuk dokter poli.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Admin tidak boleh mengubah role akunnya sendiri.
        if ($user->id === auth()->id() && $validated['role'] !== $user->role) {
            return back()
                ->withErrors(['role' => 'Role akun yang sedang digunakan tidak boleh diubah.'])
                ->withInput();
        }

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);
        $user->role = $validated['role'];
        $user->specialization = $validated['role'] === 'dokter'
            ? $validated['specialization']
            : null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data akun petugas berhasil diperbarui.');
    }
}

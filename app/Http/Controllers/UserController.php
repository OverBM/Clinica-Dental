<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OdontologoDisponibilidad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /** Lista de roles permitidos en la app */
    private array $roles = ['admin', 'recepcionista', 'odontologo', 'asistente'];

    public function index()
    {
        $users = User::latest()->paginate(12);
        $roles = $this->roles;

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = $this->roles;
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'email'        => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:6'],
            'role'         => ['required', Rule::in($this->roles)],
            'dias'         => ['nullable', 'array'],
            'dias.*'       => ['integer', 'between:1,7'],
            'hora_inicio'  => ['nullable', 'date_format:H:i'],
            'hora_fin'     => ['nullable', 'date_format:H:i', 'after:hora_inicio'],
        ], [
            'hora_fin.after' => 'La hora de fin debe ser mayor que la hora de inicio.',
        ]);

        $esOdontologo = $data['role'] === 'odontologo';
        $dias         = $data['dias'] ?? [];
        $hayHorario   = $esOdontologo && !empty($dias) && !empty($data['hora_inicio']) && !empty($data['hora_fin']);

        if ($esOdontologo && (empty($dias) xor (empty($data['hora_inicio']) || empty($data['hora_fin'])))) {
            return back()
                ->withInput()
                ->withErrors(['dias' => 'Si defines horario, marca al menos un d\u00eda y completa las horas.']);
        }

        DB::transaction(function () use ($data, $dias, $hayHorario) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            if (method_exists($user, 'assignRole')) {
                $user->assignRole($data['role']);
            }

            if ($hayHorario) {
                foreach ($dias as $dia) {
                    OdontologoDisponibilidad::create([
                        'odontologo_id' => $user->id,
                        'dia_semana'    => (int) $dia,
                        'hora_inicio'   => $data['hora_inicio'] . ':00',
                        'hora_fin'      => $data['hora_fin'] . ':00',
                    ]);
                }
            }
        });

        return redirect()->route('users.index')->with('ok', 'Usuario creado.');
    }

    public function edit(User $user)
    {
        $roles = $this->roles;
        $disponibilidad = OdontologoDisponibilidad::where('odontologo_id', $user->id)->get();
        return view('users.edit', compact('user', 'roles', 'disponibilidad'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'email'        => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password'     => ['nullable', 'string', 'min:6'],
            'role'         => ['required', Rule::in($this->roles)],
            'dias'         => ['nullable', 'array'],
            'dias.*'       => ['integer', 'between:1,7'],
            'hora_inicio'  => ['nullable', 'date_format:H:i'],
            'hora_fin'     => ['nullable', 'date_format:H:i', 'after:hora_inicio'],
        ], [
            'hora_fin.after' => 'La hora de fin debe ser mayor que la hora de inicio.',
        ]);

        $esOdontologo = $data['role'] === 'odontologo';
        $dias         = $data['dias'] ?? [];
        $hayHorario   = $esOdontologo && !empty($dias) && !empty($data['hora_inicio']) && !empty($data['hora_fin']);

        if ($esOdontologo && (empty($dias) xor (empty($data['hora_inicio']) || empty($data['hora_fin'])))) {
            return back()
                ->withInput()
                ->withErrors(['dias' => 'Si defines horario, marca al menos un d\u00eda y completa las horas.']);
        }

        DB::transaction(function () use ($user, $data, $dias, $hayHorario) {
            $user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
                ...(isset($data['password']) && $data['password'] ? ['password' => Hash::make($data['password'])] : []),
            ]);

            if (method_exists($user, 'syncRoles')) {
                $user->syncRoles([$data['role']]);
            }

            if ($hayHorario) {
                OdontologoDisponibilidad::where('odontologo_id', $user->id)->delete();
                foreach ($dias as $dia) {
                    OdontologoDisponibilidad::create([
                        'odontologo_id' => $user->id,
                        'dia_semana'    => (int) $dia,
                        'hora_inicio'   => $data['hora_inicio'] . ':00',
                        'hora_fin'      => $data['hora_fin'] . ':00',
                    ]);
                }
            } elseif (!$esOdontologo) {
                OdontologoDisponibilidad::where('odontologo_id', $user->id)->delete();
            }
        });

        return redirect()->route('users.index')->with('ok', 'Usuario actualizado.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('ok', 'Usuario eliminado.');
    }
}

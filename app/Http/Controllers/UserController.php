<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('admin');
        
        $professores = User::where('tipo_usuario', 'professor')->get();
        return view('users.index', compact('professores'));
    }

    public function create()
    {
        Gate::authorize('admin');
        return view('users.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'tipo_usuario' => 'professor',
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Professor cadastrado com sucesso!');
    }

    public function show(User $user)
    {
        Gate::authorize('admin');
        
        if ($user->tipo_usuario !== 'professor') {
            abort(404);
        }

        $reservas = $user->reservas()->with('sala')->latest()->get();
        return view('users.show', compact('user', 'reservas'));
    }

    public function edit(User $user)
    {
        Gate::authorize('admin');
        
        if ($user->tipo_usuario !== 'professor') {
            abort(404);
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('admin');
        
        if ($user->tipo_usuario !== 'professor') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['name', 'email']));

        return redirect()->route('users.index')
            ->with('success', 'Professor atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        Gate::authorize('admin');
        
        if ($user->tipo_usuario !== 'professor') {
            abort(404);
        }

        // Verificar se o professor tem reservas futuras
        if ($user->reservas()->where('data_fim', '>', now())->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Não é possível excluir um professor com reservas futuras!');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Professor excluído com sucesso!');
    }
}
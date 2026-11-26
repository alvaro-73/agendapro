<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('users'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Você não pode alterar o status da sua própria conta.'
            );
        }

        $user->active = !$user->active;
        $user->save();

        $status = $user->active ? 'ativado' : 'desativado';

        return back()->with(
            'success',
            "Usuário {$user->name} {$status} com sucesso."
        );
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class ClienteController extends Controller
{
    /**
     * Show all active (non-deleted) clients.
     */
    public function index(): View
    {
        $clientes = User::query()
            ->where('rol', 'cliente')
            ->get();

        return view('admin.clientes.index', compact('clientes'));
    }

    /**
     * Show the edit preview for the specified active client (no show route in specs).
     */
    public function edit(User $cliente): View
    {
        abort_if($cliente->rol !== 'cliente', 404, __('messages.errors.cliente_not_found'));

        return view('admin.clientes.edit', compact('cliente'));
    }
}

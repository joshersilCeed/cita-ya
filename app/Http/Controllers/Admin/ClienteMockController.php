<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LoadsMockData;
use Illuminate\View\View;

class ClienteMockController extends Controller
{
    use LoadsMockData;

    /**
     * Show all active (non-deleted) clients.
     */
    public function index(): View
    {
        $clientes = $this->getClientesActivos();

        return view('admin.clientes.index', compact('clientes'));
    }

    /**
     * Show the edit preview for the specified active client (no show route in specs).
     */
    public function edit(string $id): View
    {
        $clientes = $this->getClientesActivos();
        $cliente = $clientes[(int) $id] ?? null;

        if (! $cliente) {
            abort(404, __('messages.errors.cliente_not_found'));
        }

        unset($cliente['password'], $cliente['remember_token']);

        return view('admin.clientes.edit', compact('cliente'));
    }
}

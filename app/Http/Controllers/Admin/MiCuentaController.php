<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class MiCuentaController extends Controller
{
    /**
     * Show the administrator's own account details.
     */
    public function show(): View
    {
        $administradora = User::query()
            ->where('rol', 'administradora')
            ->first();

        if (! $administradora) {
            abort(404, __('messages.errors.administradora_not_found'));
        }

        return view('admin.mi-cuenta.show', compact('administradora'));
    }
}

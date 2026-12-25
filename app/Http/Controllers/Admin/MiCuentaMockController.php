<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LoadsMockData;
use Illuminate\View\View;

class MiCuentaMockController extends Controller
{
    use LoadsMockData;

    /**
     * Show the administrator's own account details.
     */
    public function show(): View
    {
        $administradora = null;
        foreach ($this->getUsuarios() as $usuario) {
            if ($usuario['rol'] === 'administradora' && $usuario['deleted_at'] === null) {
                $administradora = $usuario;
                break;
            }
        }

        if (! $administradora) {
            abort(404, __('messages.errors.administradora_not_found'));
        }

        unset($administradora['password'], $administradora['remember_token']);

        return view('admin.mi-cuenta.show', compact('administradora'));
    }
}

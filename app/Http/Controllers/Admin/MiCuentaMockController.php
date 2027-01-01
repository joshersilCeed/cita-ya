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
        $admin = null;
        foreach ($this->getUsuarios() as $usuario) {
            if ($usuario['rol'] === 'admin' && $usuario['deleted_at'] === null) {
                $admin = $usuario;
                break;
            }
        }

        if (! $admin) {
            abort(404, __('messages.errors.admin_not_found'));
        }

        unset($admin['password'], $admin['remember_token']);

        return view('admin.mi-cuenta.show', compact('admin'));
    }
}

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
        $admin = User::query()
            ->where('rol', 'admin')
            ->first();

        if (! $admin) {
            abort(404, __('messages.errors.admin_not_found'));
        }

        return view('admin.mi-cuenta.show', compact('admin'));
    }
}

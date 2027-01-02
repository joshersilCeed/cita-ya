<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MiCuentaController extends Controller
{
    /**
     * Show the administrator's own account details.
     */
    public function show(): View
    {
        $admin = Auth::user();

        if (! $admin || $admin->rol !== 'admin') {
            abort(404, __('messages.errors.admin_not_found'));
        }

        return view('admin.mi-cuenta.show', compact('admin'));
    }
}

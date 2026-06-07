<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('admin-panel', function (User $user) {
    // Verificamos directamente el rol en la base de datos
    return $user->rol === 'admin'; 
});

<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;










Broadcast::channel("chat.{receiver_id}", function ($user, $receiver_id) {
    foreach (['web', 'teacher', 'admin'] as $guard) {
        $u = Auth::guard($guard)->user();
        if ($u && (int) $u->getAuthIdentifier() === (int) $receiver_id) {
            return true;
        }
    }
    return false;
}, ['guards' => ['web', 'teacher', 'admin']]);


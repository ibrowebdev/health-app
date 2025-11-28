<?php
use Illuminate\Support\Facades\Auth;

/**
 * Global authenticated user
 */
function user(?string $key = null)
{
    $user = Auth::user();

    return $key ? $user?->{$key} : $user;
}

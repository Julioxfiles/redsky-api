<?php

namespace App\Http\Controllers\Auth;

use RedSky\Framework\Http\Request;
use RedSky\Framework\Http\Response;

class LogoutController
{
    public function logout(Request $request): Response
    {
        // En JWT stateless normalmente el cliente elimina el token.
        // Si luego implementas blacklist, aquí invalidas token.

        return Response::ok(
            [],
            'Logged out successfully'
        );
    }
}
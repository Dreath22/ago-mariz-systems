<?php

namespace App\Http\Middleware;

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate as FilamentAuthenticate;
use Illuminate\Http\Exceptions\HttpResponseException;

class AuthenticatePanel extends FilamentAuthenticate
{
    /**
     * Send signed-in customers to the portal before Filament denies access.
     *
     * @param  array<string>  $guards
     */
    protected function authenticate($request, array $guards): void
    {
        $user = Filament::auth()->user();

        if ($user instanceof User && $user->isCustomer()) {
            throw new HttpResponseException(redirect('/portal'));
        }

        parent::authenticate($request, $guards);
    }
}

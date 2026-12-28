<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Middleware;
use Core\Request;
use Core\Response;
use Core\Session;

/**
 * AuthMiddleware – restricts access to authenticated users only.
 */
class AuthMiddleware implements Middleware
{
    public function handle(Request $request): ?Response
    {
        if (auth()->guest()) {
            /** @var Session $session */
            $session = app(Session::class);
            $session->flash('error', 'Please log in to continue.');
            $session->set('_intended_url', $request->uri());

            return redirect('/login');
        }

        $user = auth()->user();
        if ($user && $user->isSuspended()) {
            $reason = trim((string) ($user->ban_reason ?? ''));
            $until  = !empty($user->suspended_until) ? date('M j, Y', strtotime((string) $user->suspended_until)) : null;
            $msg    = 'Your account is suspended' . ($until ? " until {$until}" : '') . ($reason !== '' ? ": {$reason}" : '.');
            auth()->logout();
            if (str_starts_with($request->uri(), '/api/')) {
                return (new Response('', 403))->json(['error' => $msg], 403);
            }
            /** @var Session $session */
            $session = app(Session::class);
            $session->flash('error', $msg);
            return redirect('/login');
        }

        return null;
    }
}

<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Middleware;
use Core\Request;
use Core\Response;
use Core\Session;

/**
 * AdminMiddleware – restricts access to Vicinity administrators & moderators.
 */
class AdminMiddleware implements Middleware
{
    public function handle(Request $request): ?Response
    {
        $isApi = str_starts_with($request->uri(), '/api/')
            || str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');

        if (auth()->guest()) {
            if ($isApi) {
                return (new Response('', 401))->json(['error' => 'Unauthorized'], 401);
            }
            /** @var Session $session */
            $session = app(Session::class);
            $session->flash('error', 'Please sign in as an administrator to continue.');
            $session->set('_intended_url', $request->uri());
            return redirect('/login');
        }

        $user = auth()->user();
        if (!$user || $user->isSuspended() || !$user->isStaff()) {
            if ($isApi) {
                return (new Response('', 403))->json(['error' => 'Administrator privileges required.'], 403);
            }
            /** @var Session $session */
            $session = app(Session::class);
            $session->flash('error', 'Access denied: Administrator privileges required.');
            return redirect('/home');
        }

        return null;
    }
}

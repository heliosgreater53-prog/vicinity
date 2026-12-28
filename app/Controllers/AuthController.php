<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\NotificationService;
use Core\Controller;
use Core\Request;
use Core\Response;
use Core\Session;

class AuthController extends Controller
{
    public function login(): Response
    {
        return $this->view('auth.login', [
            'title' => 'Sign In – Vicinity'
        ]);
    }

    public function attemptLogin(Request $request): Response
    {
        $errors = $this->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            session()->flash('_old_email', $request->post('email'));
            return $this->back();
        }

        $email    = (string) $request->post('email');
        $password = (string) $request->post('password');

        if (!auth()->attempt($email, $password)) {
            session()->flash('error', 'Invalid email or password.');
            session()->flash('_old_email', $email);
            return $this->back();
        }

        $loggedInUser = auth()->user();
        if ($loggedInUser) {
            if ($loggedInUser->isSuspended()) {
                $reason = trim((string) ($loggedInUser->ban_reason ?? ''));
                $until  = !empty($loggedInUser->suspended_until) ? date('M j, Y', strtotime((string) $loggedInUser->suspended_until)) : null;
                auth()->logout();
                session()->flash('error', 'Your account is suspended' . ($until ? " until {$until}" : '') . ($reason !== '' ? ": {$reason}" : '.'));
                session()->flash('_old_email', $email);
                return $this->back();
            }

            if (!empty($loggedInUser->is_suspended)) {
                $loggedInUser->update([
                    'is_suspended'    => 0,
                    'suspended_until' => null,
                    'ban_reason'      => null,
                ]);
            }

            NotificationService::notifyUser((int) $loggedInUser->id, [
                'title'      => 'Security notice: New sign-in detected',
                'message'    => 'Your account was signed in on ' . date('M j, Y \a\t g:i A') . '. Review security settings anytime.',
                'type'       => 'security_login',
                'category'   => 'security',
                'icon'       => 'fa-solid fa-shield-halved',
                'icon_color' => '#c0392b',
                'link'       => '/settings#account',
            ]);
        }

        session()->flash('success', 'Welcome back!');
        $intended = session()->get('_intended_url', '/home');
        session()->forget('_intended_url');

        return $this->redirect($intended);
    }

    public function signup(): Response
    {
        return $this->view('auth.signup', [
            'title' => 'Create an Account – Vicinity'
        ]);
    }

    public function register(Request $request): Response
    {
        $errors = $this->validate([
            'name'     => 'required|min:2|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            session()->flash('_old_name', $request->post('name'));
            session()->flash('_old_email', $request->post('email'));
            session()->flash('_old_handle', $request->post('handle'));
            session()->flash('_old_bio', $request->post('bio'));
            session()->flash('_old_phone', $request->post('phone'));
            session()->flash('_old_location', $request->post('location'));
            session()->flash('_old_lga', $request->post('lga'));
            return $this->back();
        }

        try {
            $user = User::create([
                'name'     => $request->post('name'),
                'email'    => $request->post('email'),
                'password' => password_hash((string) $request->post('password'), PASSWORD_BCRYPT),
                'handle'   => $request->post('handle') ? strtolower($request->post('handle')) : null,
                'bio'      => $request->post('bio') ?: null,
                'phone'    => $request->post('phone') ?: null,
                'location' => trim((string) ($request->post('location') ?? '')) ?: null,
                'lga'      => trim((string) ($request->post('lga') ?? '')) ?: null,
            ]);

            if (!$user) {
                session()->flash('error', 'Failed to create account. Please try again.');
                return $this->back();
            }

            auth()->login($user);

            NotificationService::notifyUser((int) $user->id, [
                'title'      => 'Welcome to Vicinity!',
                'message'    => 'Thanks for joining your neighborhood network. Explore local posts, groups, events, and businesses.',
                'type'       => 'vicinity_push',
                'category'   => 'system',
                'icon'       => 'fa-solid fa-bullhorn',
                'icon_color' => '#16a34a',
                'link'       => '/home',
            ]);
            NotificationService::notifyUser((int) $user->id, [
                'title'      => 'Account security active',
                'message'    => 'Your Vicinity account was created and secured. Manage your password and privacy preferences in Settings.',
                'type'       => 'security_update',
                'category'   => 'security',
                'icon'       => 'fa-solid fa-shield-halved',
                'icon_color' => '#c0392b',
                'link'       => '/settings#account',
            ]);

            session()->flash('success', 'Welcome to Vicinity! Your account has been created.');

            return $this->redirect('/home');
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();
            
            // Check for specific database constraint violations
            if (str_contains($errorMessage, 'Duplicate entry') || 
                str_contains($errorMessage, 'UNIQUE constraint') ||
                str_contains($errorMessage, 'unique_email') ||
                str_contains($errorMessage, 'unique')) {
                // Check if it's a duplicate email
                if (str_contains($errorMessage, 'email')) {
                    session()->flash('errors', ['email' => ['The email has already been taken.']]);
                } else {
                    session()->flash('error', 'The value you entered is already in use.');
                }
            } else {
                // Log the actual error for debugging
                error_log('Signup error: ' . $errorMessage);
                session()->flash('error', 'An error occurred. Please try again.');
            }
            
            return $this->back();
        }
    }

    public function logout(): Response
    {
        auth()->logout();
        session()->flash('success', 'You have been logged out.');
        return $this->redirect('/login');
    }
}

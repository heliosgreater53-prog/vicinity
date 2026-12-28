<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class PageController extends Controller
{
    public function about(Request $request): Response
    {
        $stats = [
            'users'       => 0,
            'communities' => 0,
            'businesses'  => 0,
            'events'      => 0,
            'posts'       => 0,
            'store_items' => 0,
        ];

        try {
            $pdo = Database::getInstance()->getPdo();
            $stats['users']       = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $stats['communities'] = (int) $pdo->query("SELECT COUNT(*) FROM communities")->fetchColumn();
            $stats['businesses']  = (int) $pdo->query("SELECT COUNT(*) FROM businesses")->fetchColumn();
            $stats['events']      = (int) $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
            $stats['posts']       = (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE deleted_at IS NULL")->fetchColumn();
            $stats['store_items'] = (int) $pdo->query("SELECT COUNT(*) FROM store_items")->fetchColumn();
        } catch (\Throwable) {
            // graceful fallback
        }

        return $this->view('pages.about', [
            'title' => 'About Vicinity – Hyperlocal Community Platform',
            'stats' => $stats,
        ]);
    }

    public function statsApi(Request $request): Response
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            return $this->json([
                'ok'          => true,
                'users'       => (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
                'communities' => (int) $pdo->query("SELECT COUNT(*) FROM communities")->fetchColumn(),
                'businesses'  => (int) $pdo->query("SELECT COUNT(*) FROM businesses")->fetchColumn(),
                'events'      => (int) $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
                'posts'       => (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE deleted_at IS NULL")->fetchColumn(),
                'store_items' => (int) $pdo->query("SELECT COUNT(*) FROM store_items")->fetchColumn(),
                'alerts'      => (int) $pdo->query("SELECT COUNT(*) FROM pulse_alerts WHERE status = 'active'")->fetchColumn(),
                'updated_at'  => date('g:i A'),
            ]);
        } catch (\Throwable) {
            return $this->json(['ok' => false], 500);
        }
    }

    public function landing(Request $request): Response
    {
        return $this->view('pages.landing', [
            'title' => 'Vicinity – Connect With Your Local Neighborhood',
        ]);
    }

    public function terms(): Response
    {
        return $this->view('pages.legal', [
            'title'    => 'Terms of Service – Vicinity',
            'pageKey'  => 'terms',
            'heading'  => 'Terms of Service',
            'subtitle' => 'Clear guidelines for using Vicinity safely and fairly across your community.',
            'updated'  => 'December 25, 2026',
            'icon'     => 'fa-file-contract',
        ]);
    }

    public function privacy(): Response
    {
        return $this->view('pages.legal', [
            'title'    => 'Privacy Policy – Vicinity',
            'pageKey'  => 'privacy',
            'heading'  => 'Privacy Policy',
            'subtitle' => 'How Vicinity collects, protects, and puts you in control of your personal information.',
            'updated'  => 'December 25, 2026',
            'icon'     => 'fa-user-shield',
        ]);
    }

    public function guidelines(): Response
    {
        return $this->view('pages.legal', [
            'title'    => 'Community Guidelines – Vicinity',
            'pageKey'  => 'guidelines',
            'heading'  => 'Community Guidelines',
            'subtitle' => 'Standards that help keep neighborhoods welcoming, honest, and helpful for everyone.',
            'updated'  => 'December 25, 2026',
            'icon'     => 'fa-gavel',
        ]);
    }

    public function help(): Response
    {
        return $this->view('pages.support', [
            'title' => 'Help Center – Vicinity',
            'mode'  => 'help',
        ]);
    }

    public function contact(): Response
    {
        return $this->view('pages.support', [
            'title' => 'Contact Us – Vicinity',
            'mode'  => 'contact',
        ]);
    }

    public function reportBug(): Response
    {
        return $this->view('pages.support', [
            'title' => 'Report a Bug – Vicinity',
            'mode'  => 'bug',
        ]);
    }

    public function submitSupport(Request $request): Response
    {
        $type     = strtolower(trim((string) ($request->post('type') ?? $request->json('type') ?? 'contact')));
        if (!in_array($type, ['contact', 'bug'], true)) $type = 'contact';

        $name     = trim((string) ($request->post('name') ?? $request->json('name') ?? ''));
        $email    = trim((string) ($request->post('email') ?? $request->json('email') ?? ''));
        $subject  = trim((string) ($request->post('subject') ?? $request->json('subject') ?? ''));
        $message  = trim((string) ($request->post('message') ?? $request->json('message') ?? ''));
        $pageUrl  = trim((string) ($request->post('page_url') ?? $request->json('page_url') ?? ''));
        $severity = trim((string) ($request->post('severity') ?? $request->json('severity') ?? 'medium'));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || mb_strlen($message) < 10) {
            return $this->json(['error' => 'Please fill in your name, a valid email, subject, and at least 10 characters of detail.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "INSERT INTO support_tickets (user_id, type, name, email, subject, message, page_url, severity, status, created_at)
                 VALUES (:uid, :type, :name, :email, :subject, :msg, :url, :sev, 'open', NOW())"
            )->execute([
                ':uid'     => auth()->check() ? (int) auth()->id() : null,
                ':type'    => $type,
                ':name'    => mb_substr($name, 0, 120),
                ':email'   => mb_substr($email, 0, 160),
                ':subject' => mb_substr($subject, 0, 200),
                ':msg'     => $message,
                ':url'     => $pageUrl !== '' ? mb_substr($pageUrl, 0, 300) : null,
                ':sev'     => $type === 'bug' ? mb_substr($severity, 0, 30) : null,
            ]);
            $ticketId = (int) $pdo->lastInsertId();
            return $this->json([
                'ok'        => true,
                'ticket_id' => $ticketId,
                'message'   => $type === 'bug'
                    ? "Bug report #{$ticketId} submitted! Thank you for helping improve Vicinity."
                    : "Message #{$ticketId} received! Our team will respond to {$email}.",
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not submit your request. Please try again.'], 500);
        }
    }
}

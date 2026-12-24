<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\NotificationService;
use App\Services\UserSettingsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class SettingsController extends Controller
{
    private const ALLOWED_AVATAR_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_AVATAR_SIZE     = 5 * 1024 * 1024;
    private const AVATAR_UPLOAD_DIR   = 'uploads/avatars';

    public function index(Request $request): Response
    {
        $user = auth()->user();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId   = (int) $user->id;
        $settings = UserSettingsService::getForUser($userId);

        $blockedUsers = [];
        if (!empty($settings['blocked_user_ids'])) {
            try {
                $pdo = Database::getInstance()->getPdo();
                $placeholders = implode(',', array_fill(0, count($settings['blocked_user_ids']), '?'));
                $stmt = $pdo->prepare(
                    "SELECT id, name, handle, location, lga FROM users WHERE id IN ({$placeholders}) ORDER BY name ASC"
                );
                $stmt->execute($settings['blocked_user_ids']);
                foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
                    $uObj = User::hydrate($row);
                    $blockedUsers[] = [
                        'id'              => (int) $row['id'],
                        'name'            => (string) $row['name'],
                        'handle'          => $row['handle'] ?: null,
                        'initials'        => strtoupper(substr((string) $row['name'], 0, 2)),
                        'community_label' => $uObj->communityLabel(),
                    ];
                }
            } catch (\Throwable) {
                $blockedUsers = [];
            }
        }

        return $this->view('settings.index', [
            'title'        => 'Account Settings – Vicinity',
            'user'         => $user,
            'settings'     => $settings,
            'blockedUsers' => $blockedUsers,
        ]);
    }

    /**
     * Fallback HTML form submit for profile update.
     */
    public function update(Request $request): Response
    {
        $result = $this->performProfileUpdate($request);
        if (!$result['ok']) {
            if (!empty($result['errors'])) {
                session()->flash('errors', $result['errors']);
            }
            session()->flash('error', $result['error'] ?? 'Could not update profile.');
            return $this->back();
        }

        session()->flash('success', $result['message']);
        return $this->back();
    }

    /**
     * POST /api/settings/profile (Real-time JSON)
     */
    public function apiUpdateProfile(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->performProfileUpdate($request);
        if (!$result['ok']) {
            return $this->json($result, 422);
        }

        return $this->json($result);
    }

    private function performProfileUpdate(Request $request): array
    {
        $user = auth()->user();
        if (!$user) {
            return ['ok' => false, 'error' => 'Unauthorized'];
        }

        $userId = (int) $user->id;
        $name   = trim((string) ($request->post('name') ?? $request->json('name') ?? ''));
        $rawHandle = trim((string) ($request->post('handle') ?? $request->json('handle') ?? ''));
        $handle = strtolower(preg_replace('/\s+/', '', ltrim($rawHandle, '@')) ?? '');
        $email  = trim((string) ($request->post('email') ?? $request->json('email') ?? ''));
        $phone  = trim((string) ($request->post('phone') ?? $request->json('phone') ?? ''));
        $bio    = trim((string) ($request->post('bio') ?? $request->json('bio') ?? ''));

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['name'] = 'Display name must be between 2 and 100 characters.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($handle !== '' && !preg_match('/^[a-z0-9._-]{2,50}$/', $handle)) {
            $errors['handle'] = 'Username may only use letters, numbers, dots, underscores, or hyphens (2–50 chars).';
        }
        if (mb_strlen($bio) > 160) {
            $errors['bio'] = 'Bio cannot exceed 160 characters.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'error' => reset($errors), 'errors' => $errors];
        }

        try {
            $pdo = Database::getInstance()->getPdo();

            // Check email uniqueness
            $eChk = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :uid LIMIT 1");
            $eChk->execute([':email' => $email, ':uid' => $userId]);
            if ($eChk->fetchColumn()) {
                return [
                    'ok'     => false,
                    'error'  => 'That email address is already registered to another account.',
                    'errors' => ['email' => 'Email address is already in use.'],
                ];
            }

            // Check handle uniqueness if set
            if ($handle !== '') {
                $hChk = $pdo->prepare("SELECT id FROM users WHERE handle = :handle AND id != :uid LIMIT 1");
                $hChk->execute([':handle' => $handle, ':uid' => $userId]);
                if ($hChk->fetchColumn()) {
                    return [
                        'ok'     => false,
                        'error'  => 'That username is already taken.',
                        'errors' => ['handle' => 'Username is already taken.'],
                    ];
                }
            }

            $oldEmail = (string) ($user->email ?? '');

            $user->update([
                'name'   => $name,
                'handle' => $handle !== '' ? $handle : null,
                'email'  => $email,
                'phone'  => $phone !== '' ? $phone : null,
                'bio'    => $bio !== '' ? $bio : null,
            ]);

            if (strcasecmp($oldEmail, $email) !== 0) {
                NotificationService::notifyUser($userId, [
                    'title'      => 'Security update: Email address changed',
                    'message'    => "Your account email was updated to {$email}.",
                    'type'       => 'security_email_changed',
                    'category'   => 'security',
                    'icon'       => 'fa-solid fa-shield-halved',
                    'icon_color' => '#c0392b',
                    'link'       => '/settings#account',
                ]);
            }

            return [
                'ok'      => true,
                'message' => 'Your profile settings have been updated.',
                'user'    => [
                    'id'       => $userId,
                    'name'     => $name,
                    'handle'   => $handle !== '' ? $handle : null,
                    'initials' => strtoupper(mb_substr($name, 0, 2)),
                    'email'    => $email,
                    'phone'    => $phone,
                    'bio'      => $bio,
                    'avatar'   => $user->avatar ?? null,
                ],
            ];
        } catch (\Throwable) {
            return ['ok' => false, 'error' => 'Failed to save profile settings.'];
        }
    }

    public function updatePassword(Request $request): Response
    {
        $result = $this->performPasswordUpdate($request);
        session()->flash($result['ok'] ? 'success' : 'error', $result['ok'] ? $result['message'] : $result['error']);
        return $this->redirect('/settings#account');
    }

    /**
     * POST /api/settings/password (Real-time JSON)
     */
    public function apiUpdatePassword(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->performPasswordUpdate($request);
        return $this->json($result, $result['ok'] ? 200 : 422);
    }

    private function performPasswordUpdate(Request $request): array
    {
        $user = auth()->user();
        if (!$user) {
            return ['ok' => false, 'error' => 'Unauthorized'];
        }

        $current = (string) ($request->post('current_password') ?? $request->json('current_password') ?? '');
        $newPass = (string) ($request->post('new_password') ?? $request->json('new_password') ?? '');
        $confirm = (string) ($request->post('confirm_password') ?? $request->json('confirm_password') ?? '');

        if ($current === '' || !password_verify($current, (string) $user->password)) {
            return ['ok' => false, 'error' => 'Your current password is incorrect.'];
        }

        if (strlen($newPass) < 6) {
            return ['ok' => false, 'error' => 'New password must be at least 6 characters.'];
        }

        if ($newPass !== $confirm) {
            return ['ok' => false, 'error' => 'New password and confirmation do not match.'];
        }

        $user->update([
            'password' => password_hash($newPass, PASSWORD_BCRYPT),
        ]);

        NotificationService::notifyUser((int) $user->id, [
            'title'      => 'Security update: Password changed',
            'message'    => 'Your account password was changed on ' . date('M j, Y \a\t g:i A') . '. If this was not you, secure your account immediately.',
            'type'       => 'security_password_changed',
            'category'   => 'security',
            'icon'       => 'fa-solid fa-lock',
            'icon_color' => '#c0392b',
            'link'       => '/settings#account',
        ]);

        return ['ok' => true, 'message' => 'Your password has been updated.'];
    }

    /**
     * POST /api/settings/avatar
     */
    public function apiUploadAvatar(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) $user->id;
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::AVATAR_UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        // Primary path: base64 JSON payload (immune to broken server upload_tmp_dir)
        $avatarData = trim((string) ($request->json('avatar_data') ?? $request->post('avatar_data') ?? ''));
        if ($avatarData !== '') {
            if (!preg_match('#^data:image/[a-zA-Z0-9.+-]+;base64,(.+)$#s', $avatarData, $m)) {
                return $this->json(['error' => 'Invalid image data format. Please choose a JPG, PNG, GIF, or WebP file.'], 422);
            }

            $binary = base64_decode($m[1], true);
            if ($binary === false || $binary === '') {
                return $this->json(['error' => 'Could not decode image data.'], 422);
            }

            if (strlen($binary) > self::MAX_AVATAR_SIZE) {
                return $this->json(['error' => 'Profile photo is too large (max 5 MB).'], 422);
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = $finfo ? finfo_buffer($finfo, $binary) : null;
            if ($finfo) {
                finfo_close($finfo);
            }

            if (!$mime || !in_array($mime, self::ALLOWED_AVATAR_MIME, true)) {
                return $this->json(['error' => 'Photo must be JPG, PNG, GIF, or WebP.'], 422);
            }

            $ext = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
                default      => 'jpg',
            };

            $filename = 'avatar_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destPath = $uploadRoot . '/' . $filename;
            if (file_put_contents($destPath, $binary) === false) {
                return $this->json(['error' => 'Could not save uploaded photo.'], 500);
            }

            $this->deleteLocalAvatar((string) ($user->avatar ?? ''));
            $publicUrl = '/' . self::AVATAR_UPLOAD_DIR . '/' . $filename;
            $user->update(['avatar' => $publicUrl]);

            return $this->json([
                'ok'       => true,
                'avatar'   => $publicUrl,
                'initials' => strtoupper(mb_substr((string) $user->name, 0, 2)),
                'message'  => 'Profile photo updated!',
            ]);
        }

        // Fallback multipart upload path
        if (empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            return $this->json(['error' => 'Uploaded file exceeds server maximum size (' . ini_get('post_max_size') . ').'], 422);
        }

        if (!isset($_FILES['avatar'])) {
            return $this->json(['error' => 'Please select an image file to upload.'], 422);
        }

        $file = $_FILES['avatar'];
        $err  = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err !== UPLOAD_ERR_OK) {
            $errMsg = match ($err) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Photo exceeds upload limit (' . ini_get('upload_max_filesize') . '). Please choose a smaller image.',
                UPLOAD_ERR_NO_FILE => 'Please select an image file to upload.',
                default => 'Upload failed (code ' . $err . '). Please try another image.',
            };
            return $this->json(['error' => $errMsg], 422);
        }

        if (($file['size'] ?? 0) > self::MAX_AVATAR_SIZE) {
            return $this->json(['error' => 'Profile photo is too large (max 5 MB).'], 422);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
        if ($finfo) {
            finfo_close($finfo);
        }

        if (!$mime || !in_array($mime, self::ALLOWED_AVATAR_MIME, true)) {
            return $this->json(['error' => 'Photo must be JPG, PNG, GIF, or WebP.'], 422);
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };

        $filename = 'avatar_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $uploadRoot . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return $this->json(['error' => 'Could not save uploaded photo.'], 500);
        }

        $this->deleteLocalAvatar((string) ($user->avatar ?? ''));
        $publicUrl = '/' . self::AVATAR_UPLOAD_DIR . '/' . $filename;
        $user->update(['avatar' => $publicUrl]);

        return $this->json([
            'ok'       => true,
            'avatar'   => $publicUrl,
            'initials' => strtoupper(mb_substr((string) $user->name, 0, 2)),
            'message'  => 'Profile photo updated!',
        ]);
    }

    /**
     * POST /api/settings/avatar/remove
     */
    public function apiRemoveAvatar(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $this->deleteLocalAvatar((string) ($user->avatar ?? ''));
        $user->update(['avatar' => null]);

        return $this->json([
            'ok'       => true,
            'avatar'   => null,
            'initials' => strtoupper(mb_substr((string) $user->name, 0, 2)),
            'message'  => 'Profile photo removed.',
        ]);
    }

    private function deleteLocalAvatar(string $path): void
    {
        if ($path !== '' && str_starts_with($path, '/' . self::AVATAR_UPLOAD_DIR . '/')) {
            $full = dirname(__DIR__, 2) . '/public' . $path;
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }

    /**
     * POST /api/settings/preferences
     * Real-time persistence for notification toggles, privacy visibility, appearance, language/region, additional areas, and community prefs.
     */
    public function apiSavePreferences(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();
        $updates = [];

        $prefs = $request->json('preferences') ?? $request->post('preferences');
        if (is_array($prefs)) {
            $updates['preferences'] = $prefs;
        }

        $areas = $request->json('additional_areas') ?? $request->post('additional_areas');
        if (is_array($areas)) {
            $updates['additional_areas'] = $areas;
        }

        if (empty($updates)) {
            return $this->json(['error' => 'No preference updates supplied.'], 422);
        }

        $saved = UserSettingsService::savePartial($userId, $updates);

        return $this->json([
            'ok'       => true,
            'settings' => $saved,
            'message'  => 'Preferences saved.',
        ]);
    }

    /**
     * POST /api/settings/community
     * Changes the user's primary community (LGA + neighborhood), strictly limited to once every 3 months.
     */
    public function apiChangeCommunity(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) $user->id;
        $settings = UserSettingsService::getForUser($userId);

        if (!$settings['can_change_community']) {
            return $this->json([
                'ok'       => false,
                'locked'   => true,
                'error'    => "You can only change your community once every 3 months. Next change available on {$settings['next_change_label']} ({$settings['days_remaining']} days remaining).",
                'settings' => $settings,
            ], 429);
        }

        $newLga = strtolower(trim((string) ($request->json('lga') ?? $request->post('lga') ?? '')));
        $newLoc = trim((string) ($request->json('location') ?? $request->post('location') ?? ''));

        $validLgas = array_keys(User::LGA_LABELS);
        if ($newLga === '' || !in_array($newLga, $validLgas, true)) {
            return $this->json(['error' => 'Please choose a valid community LGA.'], 422);
        }

        if ($newLga === 'other' && $newLoc === '') {
            return $this->json(['error' => 'Please enter your neighborhood location name.'], 422);
        }

        $curLga = strtolower(trim((string) ($user->lga ?? '')));
        $curLoc = trim((string) ($user->location ?? ''));

        if ($newLga === $curLga && strcasecmp($newLoc, $curLoc) === 0) {
            return $this->json([
                'ok'              => true,
                'unchanged'       => true,
                'message'         => 'Your community is already set to this neighborhood.',
                'lga'             => $user->lga,
                'location'        => $user->location,
                'community_label' => $user->communityLabel(),
                'settings'        => $settings,
            ]);
        }

        $user->update([
            'lga'      => $newLga,
            'location' => $newLoc !== '' ? $newLoc : null,
        ]);

        $nowStr = date('Y-m-d H:i:s');
        $updatedSettings = UserSettingsService::savePartial($userId, [
            'community_changed_at' => $nowStr,
        ]);

        return $this->json([
            'ok'              => true,
            'message'         => "Primary community updated to {$user->communityLabel()}. You can change it again on {$updatedSettings['next_change_label']}.",
            'lga'             => $user->lga,
            'location'        => $user->location,
            'community_label' => $user->communityLabel(),
            'settings'        => $updatedSettings,
        ]);
    }

    /**
     * GET /api/settings/block-candidates?q=...
     */
    public function apiBlockCandidates(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();
        $q = trim((string) ($request->get('q') ?? ''));

        try {
            $pdo = Database::getInstance()->getPdo();
            $settings = UserSettingsService::getForUser($userId);
            $blockedMap = array_flip($settings['blocked_user_ids']);

            $sql = "SELECT id, name, handle, location, lga FROM users WHERE id != :uid";
            $params = [':uid' => $userId];
            if ($q !== '') {
                $sql .= " AND (name LIKE :q1 OR handle LIKE :q2 OR location LIKE :q3)";
                $like = '%' . $q . '%';
                $params[':q1'] = $like;
                $params[':q2'] = $like;
                $params[':q3'] = $like;
            }
            $sql .= " ORDER BY name ASC LIMIT 30";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            $users = array_map(function (array $row) use ($blockedMap): array {
                $uObj = User::hydrate($row);
                $id   = (int) $row['id'];
                return [
                    'id'              => $id,
                    'name'            => (string) $row['name'],
                    'handle'          => $row['handle'] ?: null,
                    'initials'        => strtoupper(substr((string) $row['name'], 0, 2)),
                    'community_label' => $uObj->communityLabel(),
                    'blocked'         => isset($blockedMap[$id]),
                ];
            }, $stmt->fetchAll(\PDO::FETCH_ASSOC));

            return $this->json(['ok' => true, 'users' => $users]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not search users.'], 500);
        }
    }

    /**
     * POST /api/settings/blocked-users
     */
    public function apiUpdateBlockedUsers(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $action   = strtolower(trim((string) ($request->json('action') ?? $request->post('action') ?? '')));
        $targetId = (int) ($request->json('target_user_id') ?? $request->post('target_user_id') ?? 0);

        if (!in_array($action, ['block', 'unblock'], true) || $targetId <= 0 || $targetId === $userId) {
            return $this->json(['error' => 'Invalid block action.'], 422);
        }

        $settings = UserSettingsService::getForUser($userId);
        $list = $settings['blocked_user_ids'];

        if ($action === 'block' && !in_array($targetId, $list, true)) {
            $list[] = $targetId;
        } elseif ($action === 'unblock') {
            $list = array_values(array_filter($list, fn(int $id) => $id !== $targetId));
        }

        $saved = UserSettingsService::savePartial($userId, ['blocked_user_ids' => $list]);

        return $this->json([
            'ok'               => true,
            'blocked_user_ids' => $saved['blocked_user_ids'],
            'blocked_count'    => count($saved['blocked_user_ids']),
            'message'          => $action === 'block' ? 'User blocked. Their posts are now hidden from your feeds.' : 'User unblocked.',
        ]);
    }

    /**
     * POST /api/settings/muted-keywords
     */
    public function apiUpdateMutedKeywords(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId  = (int) auth()->id();
        $action  = strtolower(trim((string) ($request->json('action') ?? $request->post('action') ?? 'add')));
        $keyword = trim((string) ($request->json('keyword') ?? $request->post('keyword') ?? ''));

        $settings = UserSettingsService::getForUser($userId);
        $list = $settings['muted_keywords'];

        if ($action === 'add') {
            if ($keyword === '') {
                return $this->json(['error' => 'Enter a keyword to mute.'], 422);
            }
            $exists = false;
            foreach ($list as $w) {
                if (strcasecmp($w, $keyword) === 0) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $list[] = mb_substr($keyword, 0, 50);
            }
        } elseif ($action === 'remove') {
            $list = array_values(array_filter($list, fn(string $w) => strcasecmp($w, $keyword) !== 0));
        } elseif ($action === 'clear') {
            $list = [];
        }

        $saved = UserSettingsService::savePartial($userId, ['muted_keywords' => $list]);

        return $this->json([
            'ok'             => true,
            'muted_keywords' => $saved['muted_keywords'],
            'message'        => 'Content keyword preferences updated.',
        ]);
    }

    /**
     * POST /api/settings/connected-apps/revoke
     */
    public function apiRevokeApp(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();
        $appId  = trim((string) ($request->json('app_id') ?? $request->post('app_id') ?? ''));
        if ($appId === '') {
            return $this->json(['error' => 'Missing app identifier.'], 422);
        }

        $settings = UserSettingsService::getForUser($userId);
        $apps = array_values(array_filter(
            $settings['connected_apps'],
            fn(array $a) => ($a['id'] ?? '') !== $appId
        ));

        $saved = UserSettingsService::savePartial($userId, ['connected_apps' => $apps]);

        return $this->json([
            'ok'             => true,
            'connected_apps' => $saved['connected_apps'],
            'message'        => 'App access revoked.',
        ]);
    }

    /**
     * GET /api/settings/export-data
     */
    public function apiExportData(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $user   = auth()->user();
        $userId = (int) ($user->id ?? 0);
        $pdo    = Database::getInstance()->getPdo();

        $fetchByUser = function (string $sql) use ($pdo, $userId): array {
            try {
                $st = $pdo->prepare($sql);
                $st->execute([':uid' => $userId]);
                return $st->fetchAll(\PDO::FETCH_ASSOC);
            } catch (\Throwable) {
                return [];
            }
        };

        $payload = [
            'exported_at' => date('c'),
            'profile'     => [
                'id'              => $userId,
                'name'            => $user->name,
                'handle'          => $user->handle,
                'email'           => $user->email,
                'phone'           => $user->phone,
                'bio'             => $user->bio,
                'location'        => $user->location,
                'lga'             => $user->lga,
                'community_label' => $user->communityLabel(),
                'created_at'      => $user->created_at ?? null,
            ],
            'settings'      => UserSettingsService::getForUser($userId),
            'posts'         => $fetchByUser("SELECT id, content, feed, community_id, likes_count, comments_count, created_at FROM posts WHERE user_id = :uid ORDER BY id DESC"),
            'groups_joined' => $fetchByUser("SELECT c.id, c.name, c.category, cm.role, cm.joined_at FROM community_members cm JOIN communities c ON c.id = cm.community_id WHERE cm.user_id = :uid"),
            'events_created' => $fetchByUser("SELECT id, title, category, event_date, event_time, venue, location FROM events WHERE user_id = :uid ORDER BY id DESC"),
            'businesses'    => $fetchByUser("SELECT id, name, category, address, status, opening_hours FROM businesses WHERE user_id = :uid ORDER BY id DESC"),
            'saved_items'   => $fetchByUser("SELECT item_type, item_id, created_at FROM saved_items WHERE user_id = :uid ORDER BY id DESC"),
            'notifications' => $fetchByUser("SELECT id, title, message, category, is_read, created_at FROM notifications WHERE user_id = :uid ORDER BY id DESC"),
        ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        return Response::make((string) $json, 200, [
            'Content-Type'        => 'application/json; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="vicinity-my-data.json"',
        ]);
    }

    /**
     * POST /api/settings/delete-account
     */
    public function apiDeleteAccount(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $password = (string) ($request->json('password') ?? $request->post('password') ?? '');
        if ($password === '' || !password_verify($password, (string) $user->password)) {
            return $this->json(['error' => 'Password verification failed. Please enter your current password.'], 422);
        }

        $userId = (int) $user->id;
        $this->deleteLocalAvatar((string) ($user->avatar ?? ''));

        $pdo = Database::getInstance()->getPdo();
        $pdo->prepare("DELETE FROM users WHERE id = :uid")->execute([':uid' => $userId]);

        auth()->logout();

        return $this->json([
            'ok'       => true,
            'redirect' => '/signup',
            'message'  => 'Your account has been permanently deleted.',
        ]);
    }
}

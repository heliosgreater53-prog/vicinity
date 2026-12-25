<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
    $l = trim($l);
    if ($l === '' || $l[0] === '#' || !str_contains($l, '=')) continue;
    [$k, $v] = explode('=', $l, 2);
    $_ENV[trim($k)] = trim($v);
}

$pdo = Core\Database::getInstance()->getPdo();
$users = $pdo->query("SELECT id, name FROM users ORDER BY id ASC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
if (count($users) < 2) {
    echo "Need 2 users\n";
    exit(1);
}
$u1 = $users[0];
$u2 = $users[1];

$checkTyping = static function (PDO $pdo, int $viewerId, int $friendId): ?array {
    $stmt = $pdo->prepare(
        "SELECT u.id, u.name
           FROM typing_states ts
           JOIN users u ON u.id = ts.user_id
          WHERE ts.user_id = :f
            AND ts.scope = 'dm'
            AND ts.target_id = :me
            AND ts.user_id != :not_me
            AND ts.updated_at >= DATE_SUB(NOW(), INTERVAL 6 SECOND)
          LIMIT 1"
    );
    $stmt->execute([':f' => $friendId, ':me' => $viewerId, ':not_me' => $viewerId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
};

// Clear first
$pdo->exec("DELETE FROM typing_states WHERE scope = 'dm'");

// Case 1: User 1 is typing to User 2
$pdo->prepare(
    "INSERT INTO typing_states (user_id, scope, target_id, updated_at) VALUES (:u, 'dm', :t, NOW())
     ON DUPLICATE KEY UPDATE updated_at = NOW()"
)->execute([':u' => (int) $u1['id'], ':t' => (int) $u2['id']]);

$u2Sees = $checkTyping($pdo, (int) $u2['id'], (int) $u1['id']);
$u1Sees = $checkTyping($pdo, (int) $u1['id'], (int) $u2['id']);
echo "When {$u1['name']} (#{$u1['id']}) types to {$u2['name']} (#{$u2['id']}):\n";
echo "  -> {$u2['name']} sees: " . ($u2Sees ? "{$u2Sees['name']} is typing..." : "nothing") . "\n";
echo "  -> {$u1['name']} sees: " . ($u1Sees ? "{$u1Sees['name']} is typing..." : "nothing") . "\n";

// Clear and test Case 2: User 2 is typing to User 1
$pdo->exec("DELETE FROM typing_states WHERE scope = 'dm'");
$pdo->prepare(
    "INSERT INTO typing_states (user_id, scope, target_id, updated_at) VALUES (:u, 'dm', :t, NOW())
     ON DUPLICATE KEY UPDATE updated_at = NOW()"
)->execute([':u' => (int) $u2['id'], ':t' => (int) $u1['id']]);

$u1Sees = $checkTyping($pdo, (int) $u1['id'], (int) $u2['id']);
$u2Sees = $checkTyping($pdo, (int) $u2['id'], (int) $u1['id']);
echo "When {$u2['name']} (#{$u2['id']}) types to {$u1['name']} (#{$u1['id']}):\n";
echo "  -> {$u1['name']} sees: " . ($u1Sees ? "{$u1Sees['name']} is typing..." : "nothing") . "\n";
echo "  -> {$u2['name']} sees: " . ($u2Sees ? "{$u2Sees['name']} is typing..." : "nothing") . "\n";

// Clean up test rows
$pdo->exec("DELETE FROM typing_states WHERE scope = 'dm'");

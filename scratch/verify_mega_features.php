<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
    $l = trim($l);
    if ($l === '' || $l[0] === '#' || !str_contains($l, '=')) continue;
    [$k, $v] = explode('=', $l, 2);
    $_ENV[trim($k)] = trim($v);
}
$app = Core\Application::getInstance(dirname(__DIR__));
$router = $app->router;
require __DIR__ . '/../routes/web.php';
echo "Routes loaded OK!\n";

// Verify all controller classes referenced exist
$controllers = [
    App\Controllers\BusinessReviewController::class => ['index', 'store', 'reply', 'destroy'],
    App\Controllers\VerificationController::class   => ['index', 'submit', 'review'],
    App\Controllers\StoreController::class          => ['index', 'create', 'store', 'detail', 'updateStatus', 'destroy'],
    App\Controllers\PulseController::class          => ['index', 'feed', 'store', 'confirm', 'resolve'],
    App\Controllers\MessageShareController::class   => ['uploadAttachment', 'setTyping', 'reactDm', 'reactGroup', 'editDm', 'editGroup', 'deleteDm', 'deleteGroup'],
    App\Controllers\PageController::class           => ['about', 'statsApi', 'terms', 'privacy', 'guidelines', 'help', 'contact', 'reportBug', 'submitSupport'],
    App\Controllers\SavedController::class          => ['index', 'toggle', 'createCollection', 'deleteCollection', 'assignCollection'],
    App\Controllers\PostController::class           => ['votePoll', 'likeComment', 'editComment', 'deleteComment'],
];
foreach ($controllers as $cls => $methods) {
    foreach ($methods as $m) {
        if (!method_exists($cls, $m)) {
            echo "MISSING: {$cls}::{$m}\n";
            exit(1);
        }
    }
}
echo "All controller methods verified!\n";

$pdo = Core\Database::getInstance()->getPdo();
$tables = ['users','communities','businesses','events','posts','store_items','business_reviews','verification_requests','post_polls','post_poll_options','post_poll_votes','saved_collections','pulse_alerts','pulse_confirmations','post_comment_likes','direct_message_reactions','community_message_reactions','typing_states','support_tickets'];
foreach ($tables as $t) {
    $c = (int) $pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    echo "Table {$t}: {$c} rows\n";
}

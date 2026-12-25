<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
    $l = trim($l);
    if ($l === '' || $l[0] === '#' || !str_contains($l, '=')) continue;
    [$k, $v] = explode('=', $l, 2);
    $_ENV[trim($k)] = trim($v);
}
$p = Core\Database::getInstance()->getPdo();
echo "MySQL NOW(): " . $p->query("SELECT NOW()")->fetchColumn() . "\n";
echo "PHP date():  " . date('Y-m-d H:i:s') . "\n";
echo "=== typing_states ===\n";
print_r($p->query("SELECT * FROM typing_states")->fetchAll(PDO::FETCH_ASSOC));
echo "=== msgTypingBar occurrences ===\n";
$content = file_get_contents(__DIR__ . '/../app/Views/layouts/main.php');
preg_match_all('/msgTypingBar|msgTypingText|is_typing/', $content, $m);
print_r(array_count_values($m[0]));

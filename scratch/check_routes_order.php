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
echo "=== direct_messages ===\n";
foreach ($p->query('DESCRIBE direct_messages')->fetchAll(PDO::FETCH_ASSOC) as $c) {
    echo "{$c['Field']} | {$c['Type']} | Null:{$c['Null']} | Default:{$c['Default']}\n";
}
echo "\n=== Route matching check ===\n";
$app = Core\Application::getInstance(dirname(__DIR__));
$router = $app->router;
require __DIR__ . '/../routes/web.php';

$ref = new ReflectionClass($router);
$prop = $ref->getProperty('routes');
$prop->setAccessible(true);
$routes = $prop->getValue($router);
foreach ($routes as $method => $list) {
    if ($method === 'POST' || $method === 'GET') {
        foreach ($list as $rt) {
            if (is_array($rt) && isset($rt['pattern']) && str_contains($rt['pattern'], 'messages')) {
                echo "{$method} {$rt['pattern']} => " . (is_array($rt['handler']) ? implode('::', $rt['handler']) : 'closure') . "\n";
            } elseif (is_object($rt)) {
                echo "{$method} " . json_encode($rt) . "\n";
            }
        }
    }
}

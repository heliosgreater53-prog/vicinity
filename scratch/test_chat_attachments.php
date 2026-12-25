<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
    $l = trim($l);
    if ($l === '' || $l[0] === '#' || !str_contains($l, '=')) continue;
    [$k, $v] = explode('=', $l, 2);
    $_ENV[trim($k)] = trim($v);
}

$ctrl = new App\Controllers\MessageShareController();
$rm = new ReflectionMethod($ctrl, 'resolveAttachmentType');
$rm->setAccessible(true);

$cases = [
    ['image/jpeg', 'jpg', 50000],
    ['image/png', 'png', 50000],
    ['image/webp', 'webp', 50000],
    ['video/mp4', 'mp4', 2000000],
    ['video/quicktime', 'mov', 2000000],
    ['application/octet-stream', 'mp4', 2000000],
    ['audio/mpeg', 'mp3', 500000],
    ['audio/webm', 'webm', 500000],
    ['application/pdf', 'pdf', 300000],
    ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'docx', 200000],
    ['application/zip', 'docx', 200000],
    ['text/plain', 'txt', 1000],
];
foreach ($cases as [$mime, $ext, $sz]) {
    $err = null;
    $res = $rm->invokeArgs($ctrl, [$mime, $ext, $sz, &$err]);
    echo ($res ? "PASS" : "FAIL") . " {$mime} (.{$ext}) => " . json_encode($res) . ($err ? " ERR:{$err}" : "") . "\n";
}

// Check ALL routes for any literal shadowed by :param
$app = Core\Application::getInstance(dirname(__DIR__));
$router = $app->router;
require __DIR__ . '/../routes/web.php';
$ref = new ReflectionClass($router);
$prop = $ref->getProperty('routes');
$prop->setAccessible(true);
$routes = $prop->getValue($router);
$shadowed = 0;
foreach ($routes as $method => $list) {
    $seenWildcards = [];
    foreach ($list as $rt) {
        $pat = $rt['pattern'] ?? '';
        if (str_contains($pat, ':')) {
            $seenWildcards[] = $pat;
        } else {
            foreach ($seenWildcards as $wc) {
                $regex = '#^' . preg_replace('#:[a-zA-Z_][a-zA-Z0-9_]*#', '[^/]+', $wc) . '$#';
                if (preg_match($regex, $pat)) {
                    echo "SHADOWED: {$method} {$pat} is shadowed by {$wc}\n";
                    $shadowed++;
                }
            }
        }
    }
}
echo "Shadowed routes found: {$shadowed}\n";

<?php
$projectBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$projectBase = $projectBase === '' ? '' : $projectBase;
$backendBase = $projectBase . '/backend';
$distHtmlPath = __DIR__ . '/dist/index.html';

if (!is_file($distHtmlPath)) {
    http_response_code(500);
    echo 'Frontend build not found. Run npm.cmd run build.';
    exit;
}

$distHtml = file_get_contents($distHtmlPath);
if ($distHtml === false) {
    http_response_code(500);
    echo 'Unable to read built frontend output.';
    exit;
}

$configScript = '<script>window.__TECHMART_CONFIG__ = ' . json_encode([
    'basename' => $projectBase ?: '/',
    'backendBase' => $backendBase,
]) . ';</script>';

$distHtml = preg_replace(
    '/(<head[^>]*>)/i',
    '$1' . "\n    " . $configScript,
    $distHtml,
    1
);

$distHtml = str_replace('href="/assets/', 'href="' . htmlspecialchars(($projectBase ?: '') . '/dist/assets/', ENT_QUOTES) , $distHtml);
$distHtml = str_replace('src="/assets/', 'src="' . htmlspecialchars(($projectBase ?: '') . '/dist/assets/', ENT_QUOTES) , $distHtml);
?>
<?php echo $distHtml; ?>

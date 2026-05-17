<?php
header('Content-Type: text/plain; charset=UTF-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$projectBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$projectBase = $projectBase === '.' ? '' : $projectBase;
$baseUrl = $scheme . '://' . $host . ($projectBase === '' ? '' : $projectBase);

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /backend/\n";
echo "Disallow: /cart\n";
echo "Disallow: /checkout\n";
echo "Sitemap: {$baseUrl}/sitemap.xml\n";

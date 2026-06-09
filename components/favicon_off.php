<?php
$basePath = dirname($_SERVER['SCRIPT_NAME']);
if (basename($basePath) === 'pages') {
    $basePath = dirname($basePath);
}
$basePath = rtrim($basePath, '/\\');
?>
<link rel="icon" href="<?= $basePath ?>/components/favicon.ico">
<link rel="shortcut icon" href="<?= $basePath ?>/components/favicon.ico">
<link rel="apple-touch-icon" href="<?= $basePath ?>/components/favicon.ico">
<meta name="msapplication-TileImage" content="<?= $basePath ?>/components/favicon.ico">

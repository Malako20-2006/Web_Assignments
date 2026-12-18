<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $title ?> | متجر المحل</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>
<main class="<?= $layout ?? 'page' ?>">
<h1><?= $title ?></h1>
<?php if (!empty($message)) { ?><p role="alert"><?= show($message) ?></p><?php } ?>

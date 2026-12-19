<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Car Rental System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Car Rental System</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="search.php">Search cars</a>
        <?php if ($staff || $customer) { ?>
            <form method="post" action="logout.php">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                <button>Log out</button>
            </form>
        <?php } ?>
    </nav>
</header>
<main>
<h2><?= h($title) ?></h2>
<?php if ($message !== '') { ?>
    <p class="message"><?= h($message) ?></p>
<?php } ?>

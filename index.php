<?php
session_start();
require __DIR__ . "/config.php";

$stmt = $pdo->query(
    "SELECT event_id, title, description, location
     FROM events
     WHERE status = 'PUBLISHED'
     ORDER BY event_id DESC
     LIMIT 6"
);

$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

function homeEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketForge | Event Ticketing</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
</head>

<body class="tf-home">

<header class="tf-header">
    <nav class="tf-nav" aria-label="Main navigation">
        <a class="tf-logo" href="index.php">TicketForge</a>

        <div class="tf-links">
            <a href="index.php">Home</a>
            <a href="events.php">Events</a>

            <?php if (!empty($_SESSION["user_id"])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="my_bookings.php">My Bookings</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main>
    <section class="tf-hero">
        <h1>Welcome to TicketForge</h1>
        <p>Discover campus events, conferences and workshops. Reserve your seat online.</p>
        <a class="tf-button" href="events.php">Explore Events</a>
    </section>

    <section class="tf-home-events" aria-labelledby="events-heading">
        <h2 id="events-heading">Featured Events</h2>

        <?php if (!$events): ?>
            <p>No published events yet.</p>
        <?php endif; ?>

        <div class="tf-home-grid">
            <?php foreach ($events as $event): ?>
                <article class="tf-card">
                    <h3><?= homeEscape($event["title"]) ?></h3>
                    <p><?= homeEscape($event["description"]) ?></p>
                    <p>Location: <?= homeEscape($event["location"]) ?></p>

                    <a class="tf-card-link"
                       href="events.php?id=<?= (int)$event["event_id"] ?>">
                        View Event
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="tf-footer">
    <p>&copy; <?= date("Y") ?> TicketForge</p>
</footer>

</body>
</html>
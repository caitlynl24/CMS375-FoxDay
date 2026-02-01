<?php
$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$event = $_POST["event"] ?? "";
$year = $_POST["year"] ?? "";
$message = $_POST["message"] ?? "";
$secret = $_POST["secret"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Fox Day Registration Result</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Fox Day Registration</h1>
            <p>Let's see how it went...</p>
            <nav>
                <a href="index.html">Home</a> |
                <a href="events.php">View Events</a> |
                <a href="register.html">Register</a>
            </nav>
        </header>
        <main>
            <?php if (empty($name) || empty($email) || empty($event)): ?>
                <h2>Oops!</h2>
                <p>It looks like you missed a required field.</p>
                <p>Please make sure you provide your name, email, and select an event.</p>
                <a href="register.html">Go back to the registration form</a>
                <?php else: ?>
                    <h2>Welcome to Fox Day!</h2>
                    <p>Your adventure is officially booked!</p>
                    <ul>
                        <li><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></li>
                        <li><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></li>
                        <li><strong>Event:</strong> <?php echo htmlspecialchars($event); ?></li>
                        <li><strong>Year:</strong> <?php echo htmlspecialchars($year); ?></li>
                        <li><strong>Message:</strong> <?php echo htmlspecialchars($message); ?></li>
                    </ul>
                    <?php if ($secret): ?>
                        <p>Thanks for promising to keep the Fox Day secret!</p>
                    <?php endif; ?>
                <?php endif; ?>
        </main>
        <footer>
            <p>Fox Day is full of surprises - enjoy every moment!</p>
        </footer>
    </body>
</html>
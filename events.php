<?php
$events = [
    [
        "title" => "Mystery Destination Bus Ride",
        "datetime" => "April 3, 9:00 AM",
        "location" => "Mills Lawn",
        "description" => "Hop on a bus and discover a surprise 
        destination chosen by the Fox."
    ],
    [
        "title" => "Fox Day Lunch",
        "datetime" => "April 3, 12:00 PM",
        "location" => "CC",
        "description" => "Enjoy a relaxing lunch with pizza, burgers,
        hot dogs and more." 
    ],
    [
        "title" => "Campus Clue Hunt: Find the Fox",
        "datetime" => "April 3, 2:00 PM",
        "location" => "Across Campus",
        "description" => "Solve clues, explore campus, and track down
        the hidden fox." 
    ],
    [
        "title" => "Photo Booth: Fox Ears Edition",
        "datetime" => "April 3, 4:00 PM",
        "location" => "KWR",
        "description" => "Snap fun photos with fox ears, props, and
        other Fox Day decorations." 
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Fox Day Events</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Fox Day Events</h1>
            <p>Discover today's surprises!</p>
            <nav>
                <a href="index.html">Home</a> |
                <a href="events.php">View Events</a> |
                <a href="register.html">Register</a>
            </nav>
        </header>
        <main>
            <h2>Today's Fox Day Adventures</h2>
            <?php foreach ($events as $event): ?>
                <div class="event-card">
                    <h3><?php echo $event["title"]; ?></h3>
                    <p><strong>When:</strong> <?php echo $event["datetime"]; ?></p>
                    <p><strong>Where:</strong> <?php echo $event["location"]; ?></p>
                    <p><?php echo $event["description"]; ?></p>
                </div>
            <?php endforeach; ?>
        </main>
        <footer>
            <p>Fox Day is full of surprises - enjoy the adventure!</p>
        </footer>
    </body>
</html>
<?php
// Database connection
$host = 'localhost';     // Database host (usually localhost)
$dbname = 'demo_filedb'; // Database name
$username = 'root'; // Database username
$password = ''; // Database password

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Enable error reporting
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch the YouTube URL from the database
$sql = "SELECT * FROM `videos`"; // Assuming you want the first video
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Fetch the result
$video = $stmt->fetch(PDO::FETCH_ASSOC);
if ($video) {
    $videoUrl = $video['video_url'];
} else {
    echo "Video not found!";
}
?>


<?php
// Example YouTube URL (you'll retrieve this from the database)
$videoUrl = $video['video_url']; // From database query above

// Parse the URL and extract the video ID
parse_str(parse_url($videoUrl, PHP_URL_QUERY), $videoParams);
$videoId = isset($videoParams['v']) ? $videoParams['v'] : null;

if ($videoId) {
    echo "Video ID: " . $videoId; // You can see the extracted video ID for testing
} else {
    echo "Invalid YouTube URL!";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Embedded YouTube Video</title>
</head>
<body>
    <h1>Watch the Video</h1>

    <?php
    // Embed the YouTube video using iframe
    if ($videoId) {
        echo '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    } else {
        echo "Video not available.";
    }
    ?>

</body>
</html>

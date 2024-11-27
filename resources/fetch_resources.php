<?php
$server = "localhost";
$username = "root"; 
$password = ""; 
$database = "studymatejiit";
$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$chapter_id = $_GET['chapid'];
$type = $_GET['type'];
$subtype = $_GET['subtype'] ?? '';

$sql = "SELECT * FROM `resources` WHERE chapter_id = ? AND type = ?";
$params = [$chapter_id, $type];

if ($subtype === 'pyq') {
    $sql .= " AND subtype = ?";
    $params[] = 'pyq';
}

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($type == 'video') {
    while ($row = mysqli_fetch_assoc($result)) {
        $videoUrl = $row['video_url'];
        preg_match('/(?:https?:\/\/)?(?:www\.)?youtube\.com\/(?:watch\?v=|embed\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $matches);
        if (isset($matches[1])) {
            $videoId = $matches[1];
            echo '<div class="resource video-resource">
                <h3>' . htmlspecialchars($row['title'] ?? "Video Resource") . '</h3>
                <div class="video-container">
                    <iframe width="560px" height="315px" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>';
        } else {
            echo "<p>Invalid YouTube URL.</p>";
        }
    }
} elseif ($type == 'pdf') {
    while ($row = mysqli_fetch_assoc($result)) {
        $title = $subtype === 'pyq' ? 'Previous Year Question' : 'PDF Resource';
        echo '<div class="resource pdf-resource">
            <h3>' . htmlspecialchars($row['title'] ?? $title) . '</h3>
            <a href="labproject/uploads/pdf/'.$row['file_url'].'" target="_blank" class="pdf-download">
                <img src="pdf-icon.png" alt="PDF Icon" class="pdf-icon">
                <span>Download ' . ($subtype === 'pyq' ? 'PYQ' : 'PDF') . '</span>
            </a>
        </div>';
    }
} elseif ($type == 'tutorial') {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="resource tutorial-resource">
            <h3>' . htmlspecialchars($row['title'] ?? "Tutorial Resource") . '</h3>
            <p>' . htmlspecialchars($row['description'] ?? "No description available.") . '</p>
            <a href="' . htmlspecialchars($row['tutorial_url']) . '" target="_blank" class="tutorial-link">View Tutorial</a>
        </div>';
    }
} else {
    echo "<p>Invalid resource type.</p>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
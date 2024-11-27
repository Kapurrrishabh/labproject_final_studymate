<?php 
 $server="localhost" ;
 $username="root" ; 
 $password="" ; 
 $database="studymatejiit" ;
 $conn=mysqli_connect($server,$username,$passsword,$database);
?>
<!doctype html>
<html lang="en">
<?php
 $header_chapter_id=$_GET['chapid'];
$sql="SELECT * FROM `sem1 physics` WHERE chapter_id=$header_chapter_id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $row['chapter_name'];?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="./style.css">
</head>

<body>

<div class="heading">
    <h2>All Resources Are Available Here!</h2>
    <button class="btn" name="addpdf">Add Slides</button> 
  </div>
    
    <div class="navigate">
        <div class="d-flex flex-column flex-shrink-0 p-3 bg-body-tertiary "       style="width: 280px; height:100vh">
            <a href="/"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto   link-body-emphasis text-decoration-none">
                <svg class="bi pe-none me-2" width="40" height="32">
                    <use xlink:href="#bootstrap"></use>
                </svg>
                <span class="fs-4">Navigate</span>
            </a>
            <hr>
            <div id="nav">
                <div class="videonav">
                    <button id="videonav">Videos</button>
                </div>
                <div class="tutorialnav">
                    <button id="tutnav">Tutorials</button>
                </div>
                <div class="slidesnav">
                    <button id="slidesnav">Slides</button>
                </div>
                <div class="pyqnav">
                    <button id="pyqnav">PYQ'S</button>
                </div>
            </div>
     


            <hr>
        </div> 

    
<div class="videolist">
  
    <?php
    error_reporting(E_ALL);  // Report all types of errors
    ini_set('display_errors', 1);
    if(isset($_GET['chapid'])){

    $chapter_id=$_GET['chapid'];
    $sql="SELECT * FROM `resources` WHERE chapter_id= $chapter_id";
    $result=mysqli_query($conn,$sql);
    while ($rows = mysqli_fetch_assoc($result)) {
        $videoUrl = $rows['video_url'];
        
        // Regular expression to extract video ID from YouTube URL
        preg_match('/(?:https?:\/\/)?(?:www\.)?youtube\.com\/(?:watch\?v=|embed\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $matches);
        
        if (isset($matches[1])) {
            $videoId = $matches[1]; // Extracted video ID
            
            // Embed the YouTube video in an iframe
            echo '<div class="video1 vid">
            <h3>This is Lecture 1</h3>
           <iframe width="560" height="315" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>';
        } else {
            // Handle the case where the video ID cannot be extracted
            echo "Invalid YouTube URL.";
        }
    }

    }
    else {
        echo "Chapter ID is missing.";
    }
   
    ?>
</div>
</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="./script.js"></script>
</body>

</html>
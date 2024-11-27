<?php 
$server = "localhost";
$username = "root"; 
$password = ""; 
$database = "studymatejiit";
$conn = mysqli_connect($server, $username, $password, $database);

$header_chapter_id = $_GET['chapid'];
$sql = "SELECT * FROM `sem1 physics` WHERE chapter_id=$header_chapter_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($row['chapter_name']);?> - Educational Resources</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <nav class="navbar">
        <h2>Resources</h2>
        <div class="nav-buttons">
            <button class="nav-button" id="videonav">Videos</button>
            <button class="nav-button" id="tutnav">Tutorials</button>
            <button class="nav-button" id="pdfnav">Slides</button>
            <button class="nav-button" id="pyqnav">PYQ's</button>
        </div>
        <button class="nav-button add-resource-btn" data-bs-toggle="modal" data-bs-target="#addResourceModal">Add
            Resource</button>
    </nav>

    <main class="content">
        <div class="heading">
            <h1><?php echo htmlspecialchars($row['chapter_name']);?> Resources</h1>
        </div>
        <div id="resourceContent">
            <!-- Resources will be loaded here -->
        </div>
    </main>

    <!-- Modal for Adding Resources -->
    <div class="modal fade" id="addResourceModal" tabindex="-1" aria-labelledby="addResourceModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addResourceModalLabel">Add Resource</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="resourceForm" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="resourceType" class="form-label">Resource Type</label>
                            <select class="form-select" id="resourceType" name="resourceType" required>
                                <option value="video">Video</option>
                                <option value="pdf">PDF</option>
                                <option value="tutorial">Tutorial</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="resourceLink" class="form-label">Resource Link/Upload</label>
                            <input type="text" class="form-control" id="resourceLink" name="resourceLink"
                                placeholder="Enter YouTube link or PDF URL" required>
                            <input type="file" class="form-control mt-2" id="pdfFile" name="pdfFile"
                                accept="application/pdf" style="display: none;">
                        </div>
                        <input type="hidden" name="chapter_id" value="<?php echo $header_chapter_id; ?>">
                        <button type="submit" name="modalsubmit" class="btn btn-primary">Add Resource</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const navButtons = document.querySelectorAll('.nav-button:not(.add-resource-btn)');
        const resourceContent = document.getElementById('resourceContent');

        function loadResources(type, subtype = '') {
            resourceContent.innerHTML = '<p>Loading...</p>';
            fetch(`fetch_resources.php?chapid=<?php echo $header_chapter_id; ?>&type=${type}&subtype=${subtype}`)
                .then(response => response.text())
                .then(data => {
                    resourceContent.innerHTML = data;
                })
                .catch(error => {
                    console.error('Error:', error);
                    resourceContent.innerHTML = '<p>Error loading resources.</p>';
                });
        }

        navButtons.forEach(button => {
            button.addEventListener('click', function() {
                const type = this.id.replace('nav', '');
                loadResources(type, type === 'pyq' ? 'pyq' : '');
            });
        });

        // Load videos by default
        loadResources('video');

        // Handle form submission
        document.getElementById('resourceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);

            // Append the PDF file if the resource type is PDF
            if (document.getElementById('resourceType').value === 'pdf') {
                const pdfFileInput = document.getElementById('pdfFile');
                if (pdfFileInput.files.length > 0) {
                    formData.append('pdfFile', pdfFileInput.files[0]);
                } else {
                    alert("Please select a PDF file to upload.");
                    return;
                }
            }

            fetch('add_resource.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log(data);
                // Reload the current resource type
                loadResources(document.getElementById('resourceType').value);
                // Close the modal
                var modal = bootstrap.Modal.getInstance(document.getElementById('addResourceModal'));
                modal.hide();
                // Reset the form
                this.reset();
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });

        // Show/hide the PDF file input based on resource type selection
        document.getElementById('resourceType').addEventListener('change', function() {
            const pdfFileInput = document.getElementById('pdfFile');
            const resourceLinkInput = document.getElementById('resourceLink');
            if (this.value === 'pdf') {
                pdfFileInput.style.display = 'block';
                resourceLinkInput.style.display = 'none';
                resourceLinkInput.removeAttribute('required');
                pdfFileInput.setAttribute('required', 'required');
            } else {
                pdfFileInput.style.display = 'none';
                resourceLinkInput.style.display = 'block';
                pdfFileInput.removeAttribute('required');
                resourceLinkInput.setAttribute('required', 'required');
            }
        });
    });
    </script>
</body>

</html>


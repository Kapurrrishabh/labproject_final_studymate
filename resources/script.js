document.addEventListener('DOMContentLoaded', function() {
    const resourceContent = document.getElementById('resourceContent');
    const navButtons = document.querySelectorAll('.nav-button:not(.add-resource-btn)');
    const addResourceBtn = document.getElementById('addResourceBtn');
    const addResourceModal = document.getElementById('addResourceModal');
    const closeModalBtn = addResourceModal.querySelector('.close');
    const resourceForm = document.getElementById('resourceForm');
    const resourceTypeSelect = document.getElementById('resourceType');
    const resourceLinkGroup = document.getElementById('resourceLinkGroup');
    const pdfFileGroup = document.getElementById('pdfFileGroup');
    const chapterId = document.getElementById('chapterId').value;

    function loadResources(type) {
        resourceContent.innerHTML = '<p>Loading...</p>';
        fetch(`fetch_resources.php?type=${type}&chapter_id=${chapterId}`)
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
            navButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            const type = this.getAttribute('data-type');
            loadResources(type);
        });
    });

    addResourceBtn.onclick = function() {
        addResourceModal.style.display = "block";
    }

    closeModalBtn.onclick = function() {
        addResourceModal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == addResourceModal) {
            addResourceModal.style.display = "none";
        }
    }

    resourceTypeSelect.addEventListener('change', function() {
        if (this.value === 'pdf') {
            resourceLinkGroup.style.display = 'none';
            pdfFileGroup.style.display = 'block';
        } else {
            resourceLinkGroup.style.display = 'block';
            pdfFileGroup.style.display = 'none';
        }
    });

    resourceForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('add_resource.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log(data);
            addResourceModal.style.display = "none";
            loadResources(formData.get('resourceType'));
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });

    // Load videos by default
    navButtons[0].classList.add('active');
    loadResources('video');
});


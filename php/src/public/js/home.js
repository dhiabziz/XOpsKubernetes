document.addEventListener("DOMContentLoaded", function() {
    let currentPage = 1;
    const contentDiv = document.getElementById("job-container");
    const loadingDiv = document.getElementById("loading-container");

    loadContent(currentPage);

    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            currentPage++;
            loadContent(currentPage);
        }
    }, {threshold: 1.0});

    observer.observe(loadingDiv);

    function loadContent(page) {
        loadingDiv.style.display = 'block';

        
    }
})
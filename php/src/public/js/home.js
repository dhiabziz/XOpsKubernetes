let currentPage = 1;
let hasMoreContent = true;
let isLoading = false;

const debouncedLoadContent = debounce(loadContent, 600);

function loadContent(page) {
    const contentDiv = document.getElementById("job-cards");
    const loadingDiv = document.getElementById("loading");

    hasMoreContent = true;

    let query = buildFilterQuery();
    query += `&page=${page}`;

    fetch(`/search?${query}`)
        .then(response => response.text())
        .then(data => {
                console.log(data);
                if (!data) {
                    hasMoreContent = false;
                    const loadingText = document.getElementById("loading-text");
                    loadingText.innerText = 'Tidak ada lagi lowongan yang tersedia';
                } else {
                    contentDiv.insertAdjacentHTML('beforeend', data);
                    loadingText.innerText = 'Memuat konten...';
                }
        })
        .catch(error => {
            console.error('Error fetching content:', error);
        });
}

function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    const allDropdowns = document.getElementsByClassName('dropdown-content');

    for (let i = 0; i < allDropdowns.length; i++) {
        if (allDropdowns[i] !== dropdown) {
            allDropdowns[i].style.display = 'none';
        }
    }

    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

window.onclick = function(event) {
    if (!event.target.matches('.filter-button')) {
        const dropdowns = document.getElementsByClassName('dropdown-content');
        for (let i = 0; i < dropdowns.length; i++) {
            const openDropdown = dropdowns[i];
            if (!openDropdown.contains(event.target)) {
                openDropdown.style.display = 'none';
            }
        }
    }
}

function applyFilter()
{
    currentPage = 1;
    $query = buildFilterQuery();
    sendRequest($query);
}

function sendRequest($query)
{
    let xhr = new XMLHttpRequest();
    let url = '/search?' + $query;
    
    xhr.open('GET', url);
    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById('job-cards').innerHTML = this.responseText;
        }
    };

    xhr.send();
}

function buildFilterQuery() {
    let searchWord = document.getElementById("search-input").value;
    let selectedDateOrder = document.querySelector('input[name="date"]:checked')?.value || '';
    let selectedLocationType = getCheckedValues('location-type-dropdown');
    let selectedJobType = getCheckedValues('job-type-dropdown');

    let query = [
        `search=${searchWord}`,
        `date=${selectedDateOrder}`,
        `locationType=${selectedLocationType}`,
        `jobType=${selectedJobType}`
    ];;

    
    return query.join("&");
}

function getCheckedValues(dropdownId) {
    const checkboxes = document.querySelectorAll(`#${dropdownId} input[type="checkbox"]:checked`);
    let values = [];
    checkboxes.forEach(checkbox => {
        values.push(checkbox.parentElement.textContent.trim());
    });
    return values.join(',');
}

function debounce(func, delay) {
    let timeout;
    return function () {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            func.apply(this, arguments);
        }, delay);
    };
}

document.querySelectorAll('.dropdown-content .btn').forEach(button => {
    button.addEventListener('click', applyFilter);
    button.addEventListener('click', updateAutoScrollText);
});

searchButton = document.getElementById("search-btn");
searchButton.addEventListener('click', applyFilter);
searchButton.addEventListener('click', updateAutoScrollText);


window.addEventListener('scroll', () => {
    if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight) {
        currentPage++;
        debouncedLoadContent(currentPage);
    }
})

function updateAutoScrollText() {
    const documentHeight = document.documentElement.scrollHeight;
    const viewportHeight = window.innerHeight;

    if (documentHeight <= viewportHeight) {
        const loadingText = document.getElementById("loading-text");
        loadingText.innerText = 'Tidak ada lagi lowongan yang tersedia';
    }
}

const dialog = document.querySelector("dialog");
const deleteBtn = document.querySelectorAll('.delete');
let deleteId = null;

if (dialog && deleteBtn) {
    deleteBtn.forEach(button => {
        button.addEventListener('click', function (e) {
            deleteId = button.id;
            dialog.showModal();
    })});

    const closeBtn = document.querySelector("#close-btn");
    closeBtn.addEventListener("click", function() {
        dialog.close();
    });

    const confirmBtn = document.querySelector("#confirm-btn");
    confirmBtn.addEventListener("click", function() {
        deleteUrl = window.location.href + 'lowongan/' + deleteId +  '/delete';
        console.log(deleteUrl);
        sendGetRequest(deleteUrl, function(){
            window.location.href = '/';
            dialog.close();
        });
    });
}
function handleFormSubmit(formId, url, onSuccess) {
    form = document.querySelector(formId);
    if (!form) {
        return;
    }

    form.addEventListener("submit", function(e) {
        e.preventDefault();
        sendFormSubmit(form, url, onSuccess);
    });
}

function sendFormSubmit(form, url, onSuccess) {
    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();

    xhr.open("post", url, true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            onSuccess(xhr.responseText);
        } else if (xhr.status >= 400 && xhr.status < 600) {
            try {
                const jsonResponse = JSON.parse(xhr.responseText);
                updateErrorFields(jsonResponse);
            } catch (error) {
                console.error("Error parsing JSON response:", error);
                handleFormError("An error occurred while processing your request.");
            }
        }
    };

    xhr.send(formData);
}

function updateErrorFields(response) {
    errorElements = document.querySelectorAll(".form-error");
    errorElements.forEach(function (element) {
        element.style.display = 'none';
    });

    for (const key in response.error) {
        idName = "#form-error-" + key;
        errorElement = document.querySelector(idName);

        if (errorElement) {
            console.log(errorElement);
            errorElement.style.display = 'block';
            errorElement.style.color = '#c13131';
            errorElement.textContent = response.error[key];
        }
    }
}

// function handleFormError(errorMessage) {
//     console.error('Error:', errorMessage);
//     const errorContainer = document.querySelector('#errorContainer');
//     if (errorContainer) {
//         errorContainer.innerHTML = errorMessage;
//         errorContainer.style.display = 'block';
//     }
// }
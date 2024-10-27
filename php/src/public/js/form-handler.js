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
    var formData = new FormData(form);
                
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data.includes('error')) {
            try {
                updateErrorFields(JSON.parse(data));
            }
            catch (error) {
                document.body.innerHTML = data;
            }
        } else {
            onSuccess(data);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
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
            errorElement.style.display = 'block';
            errorElement.style.color = '#c13131';
            errorElement.textContent = response.error[key];
        }
    }
}
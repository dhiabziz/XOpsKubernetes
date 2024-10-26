document.addEventListener("DOMContentLoaded", () => {
    const steps = document.querySelectorAll(".auth-input.step");
    let currentStep = 0;

    function showStep(step) {
        steps.forEach((s, i) => s.style.display = i === step ? "block" : "none");
    }

    showStep(currentStep);

    function validateStep(step, isSubmit) {
        const formData = new FormData();
        
        formData.append('step', step);

        steps[step].querySelectorAll("input").forEach(input => {
            formData.append(input.name, input.value);
        });

        fetch("/register", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes('error')) {
                try {
                    updateErrorFields(JSON.parse(data));
                }
                catch (error) {
                    alert(data);
                }
            }
            else if (isSubmit) {
                window.location.href = '/';
            }
            else {
                currentStep = currentStep + 1;
                showStep(currentStep);
            }
        })
        .catch(error => console.error("Error:", error));
    }

    document.querySelectorAll(".auth-btn.role-btn").forEach(button => {
        button.addEventListener("click", (e) => {
            chooseRole(button.value);
        });
    });

    document.querySelectorAll(".auth-btn.next-btn").forEach(button => {
        button.addEventListener("click", (e) => {
            e.preventDefault();
            validateStep(currentStep, false);
        });
    });

    document.querySelectorAll(".auth-btn.prev-btn").forEach(button => {
        button.addEventListener("click", (e) => {
            e.preventDefault();
            currentStep = currentStep - 1;
            showStep(currentStep, false);
        });
    });

    document.querySelectorAll("#confirm-register").forEach(button => {
        button.addEventListener("click", (e) => {
            e.preventDefault();
            validateStep(currentStep, true);
        });
    });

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

    function chooseRole(role)
    {
        const formData = new FormData();
        formData.append('step', currentStep);
        formData.append('role', role);

        fetch('/register', {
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
                    alert(data);
                }
            }
            currentStep = currentStep + 1;
            showStep(currentStep);
        })
        .catch(error => console.error('Error:', error));
    }


});

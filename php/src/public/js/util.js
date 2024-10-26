function sendGetRequest(url, onSuccess) {
    fetch(url, {
        method: 'GET',
    })
    .then(response => response.text())
    .then(data => {
        if (data.includes('error')) {
            alert('An error occurred: ' + data);
        } else {
            onSuccess(data);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
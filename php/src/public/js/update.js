const CTX_CREATE = 1;
const CTX_UPDATE = 2;
const CTX_DELETE = 3;
const CTX_UNDEFINED = -1;


document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("#form-update");
    const dialog = document.querySelector("dialog");
    if (form) {
        form.addEventListener("submit", function(e) {
            e.preventDefault();
        });
        const submitBtn = document.querySelector('#form-submit-btn');
        submitBtn.addEventListener('click', function (e) {
            e.preventDefault();
            dialog.showModal(); 
        });    
    }
    else {
        const deleteBtn = document.querySelector('#delete-lowongan');
        deleteBtn.addEventListener('click', function (e) {
            dialog.showModal(); 
        });    
    }
    
    const closeBtn = document.querySelector("#close-btn");
    closeBtn.addEventListener("click", function() {
        dialog.close();
    });
    
    const confirmBtn = document.querySelector("#confirm-btn");
    confirmBtn.addEventListener("click", function() {
        switch(updateContext()){
            case CTX_CREATE:
                sendFormSubmit(form, window.location.href, function(){
                    window.location.href = '/';
                });
                break;
            case CTX_UPDATE:
                sendFormSubmit(form, window.location.href, function(){
                    if (window.location.href.endsWith('/edit')) {
                        window.location.href = window.location.href.replace('/edit', '');
                    }
                    else {
                        window.location.href = '/';
                    }
                });
                break;
            case CTX_DELETE:
                sendGetRequest(window.location.href + '/delete', function(){
                    window.location.href = '/';
                });
                window.location.href = '/';
                break;
            default:
                window.location.href = '/';
        }
        dialog.close();
    });
});

function updateContext() {
    if (window.location.href.endsWith('create') || window.location.href.endsWith('apply')) {
        return CTX_CREATE;
    }
    else if (window.location.href.endsWith('edit') || window.location.href.endsWith('profile')) {
        return CTX_UPDATE;
    }
    else {
        return CTX_DELETE;
    }
}
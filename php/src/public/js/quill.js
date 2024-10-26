const options = {
    placeholder: 'Waiting for your precious content',
    theme: 'snow'
};

const quill = new Quill('#quillEditor', options);
const textarea = document.querySelector('#hiddenArea');
const submitBtn = document.querySelector("#confirm-btn");

if (textarea && submitBtn) {
    document.querySelector('#hiddenArea');
    submitBtn.addEventListener("click", (e) => {
        textarea.value = quill.root.innerHTML;
    });
}
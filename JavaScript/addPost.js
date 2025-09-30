function validateForm(e) {
    let title = document.getElementById("title");
    let postContent = document.getElementById("postContent");

    if (title.value == "" || title.value == null) {
        title.style.border = "red 1px solid";
        e.preventDefault();
    }
    else {
        title.style.border = "none";
    }

    if (postContent.value == "") {
        postContent.style.border = "red 1px solid";
        e.preventDefault();
    }
    else {
        postContent.style.border = "none";
    }
}

function clearForm(e) {
    e.preventDefault();
    let title = document.getElementById("title");
    let postContent = document.getElementById("postContent");
    title.value = "";
    postContent.value = "";
}

let submitButton = document.getElementById("submitButton");
submitButton.addEventListener("click", validateForm);

let resetButton = document.getElementById("resetButton");
resetButton.addEventListener("click", clearForm);
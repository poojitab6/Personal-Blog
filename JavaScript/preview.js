let postPreview = false;

function getDate() {
    let date = new Date();
    year = date.getFullYear();
    month = date.getMonth() + 1;
    day = date.getDay();

    hour = date.getHours();
    minute = date.getMinutes();
    seconds = date.getSeconds();

    return `${year}-${month}-${day} ${hour}:${minute}:${seconds}`;

}


function openOverlay(e) {
    e.preventDefault();
    let title = document.getElementById("title").value;
    let post = document.getElementById("postContent").value;
    let overlay = document.getElementsByClassName('overlay')[0];
    overlay.style.display = 'flex';

    let titleContent = document.createElement('h2');
    titleContent.textContent = title;
    titleContent.id = 'titleContent';

    let postContent = document.createElement('p');
    postContent.textContent = post;

    let time = document.createElement('p');
    time.textContent = getDate();
    time.id = 'time';

    let heading = document.createElement('article');
    heading.id = 'overlayHeading';

    heading.appendChild(titleContent);
    heading.appendChild(time);

    let overlayContent = document.createElement('section');
    overlayContent.className = "overlayContent";
    overlayContent.appendChild(heading);
    overlayContent.appendChild(postContent);

    let previewButtons = document.getElementsByClassName('previewButtons')[0];
    overlay.insertBefore(overlayContent, previewButtons);
    postPreview = true;

}

function uploadPost(e) {

    if (postPreview) {
        let post = document.getElementById("addPost");
        post.submit();
    }

}

function editPost(e) {
    if (postPreview) {
        let overlay = document.getElementsByClassName("overlay")[0];
        let overlayContent = document.getElementsByClassName('overlayContent')[0];
        if (overlayContent) {
            overlay.removeChild(overlayContent);
        }
        overlay.style.display = "none";
        postPreview = false;
    }
}

let previewButton = document.getElementById("preview");
previewButton.addEventListener("click", openOverlay);

let uploadButton = document.getElementsByClassName("uploadButton")[0];
uploadButton.addEventListener("click", uploadPost);

let editButton = document.getElementsByClassName("editButton")[0];
editButton.addEventListener("click", editPost);
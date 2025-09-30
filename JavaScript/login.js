let login = false;

function openOverlay(e) {

    let email = document.querySelector("input[type='email']");
    let password = document.querySelector("input[type='password']");
    let loginForm = document.getElementById("loginForm");

    if (email.value === "ec24306@qmul.ac.uk" && password.value === "p") {
      e.preventDefault();
      let overlay = document.querySelector(".overlay");
      overlay.style.display = "flex";
      login = true;
    }
    else {
      loginForm.submit();
    }

}

function closeOverlay(e) {
    let overlay = document.getElementsByClassName("overlay")[0];
    let loginForm = document.getElementById("loginForm");
    if (login) {
      overlay.style.display = "none";
      loginForm.submit();
    }
}

let submitButton = document.getElementById("submitButton");
submitButton.addEventListener("click", openOverlay);

let closeButton = document.querySelector(".closeButton");
closeButton.addEventListener("click", closeOverlay);
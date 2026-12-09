button = document.getElementsByClassName("create-post");
foreground = document.getElementById("window");
notpost = document.getElementsByClassName("not-post");
close = document.getElementById("close");
textarea = document.getElementById("text");
title = document.getElementById("title");
imgs = document.getElementById("imgs");

button[0].addEventListener("mousedown", () => { // OR CLICK INSTEAD OF MOUSEDOWN? (DID WORK WORSE I GUESS)
    show();
})

close.addEventListener("mousedown", () => {
    hide();
})

function show()
{
    foreground.style.display = "block";
    Array.from(notpost).forEach((element) => {
        element.style.filter = "blur(4px)";
    });
}

function hide()
{
    Array.from(notpost).forEach((element) => {
        element.removeAttribute("style");
    })
    
    foreground.style.display = "none";
    textarea.value = "";
    title.value = "";
    imgs.value = "";
}
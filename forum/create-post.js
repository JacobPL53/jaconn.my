    button = document.getElementsByClassName("create-post");
    foreground = document.getElementById("window");

    document.getElementsByClassName("create-post")[0].addEventListener("mousedown", () => { // OR CLICK INSTEAD OF MOUSEDOWN? (DID WORK WORSE I GUESS)
        foreground.style.display = "block";
        console.log('CLICKED');
    })

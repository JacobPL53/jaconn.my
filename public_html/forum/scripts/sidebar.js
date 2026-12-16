sidebar = document.getElementById("sidebar");
sidebarTF = document.getElementById("createText");

sidebar.addEventListener("mouseenter", () => {
    setTimeout(() =>
        { sidebarTF.innerHTML = "Create a post" }
    , 25);
})


sidebar.addEventListener("mouseleave", () => {
    sidebarTF.innerHTML = ""
})
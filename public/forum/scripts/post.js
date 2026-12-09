postButton = document.getElementById('post-button');
title = document.getElementById('title');
text = document.getElementById('text');
closeB = document.getElementById('close');
formW = document.getElementById('window');
file = document.getElementById('imgs');
fileLabel = document.getElementById('file');
form = document.getElementById('post-a-post');

file.addEventListener('change', (e) => {
  if (e.target.files[0]) {
    i = 0
    Array.from(e.target.files).forEach(() => {
        
        newElement = document.createElement("span");
        newElement.classList.add("sent-file");
        newElement.innerHTML = e.target.files[i].name;
          
        form.insertBefore(newElement, postButton);
        
        i++;
    })
  }
});

titleCheck = false;
textCheck = false;

postButton.disabled = true;

title.addEventListener('input', () => {
    if(title.value != '') { titleCheck = true; }
    else { titleCheck = false; }

    if(titleCheck && textCheck) { postButton.disabled = false; } else postButton.disabled = true;
})

text.addEventListener('input', () => {
    if(text.value != '') { textCheck = true; }
    else { textCheck = false; }

    if(titleCheck && textCheck) { postButton.disabled = false; } else postButton.disabled = true;
})

let postClicked = false;

postButton.addEventListener('click', () => {
    postClicked = true;
})

window.addEventListener('beforeunload', (event) => {
    if((titleCheck || textCheck) && !postClicked)
    {
        event.preventDefault();
        event.returnValue = '';
}});

closeB.addEventListener('onmousedown', () => {
    closeB.img.src="images/close_clicked.svg";
})

closeB.addEventListener('onmouseup', () => {
    closeB.img.src="images/close.svg";
    window.style.display="none";
})
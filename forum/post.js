postButton = document.getElementById('submit');
title = document.getElementById('title');
text = document.getElementById('text');
submit = document.getElementById('submit');
closeB = document.getElementById('close');
formW = document.getElementById('window');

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

submit.addEventListener('click', () => {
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
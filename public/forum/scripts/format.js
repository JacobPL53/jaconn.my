/*italic = document.getElementById("italic");
bold = document.getElementById("bold");
underline = document.getElementById("underline");
size = document.getElementById("sizes");
decrease = document.getElementById("decrease");
increase = document.getElementById("increase");
textfield = document.getElementById('text');

fItalic = false;
fBold = false;
fUnderline = false;
DEFAULTSIZE = 20;
STEP = 2;

start = 0;
end = 0;

sizePX = 20; // DEFAULT

function InsertFormat(pre, ins1, ins2, pos1, pos2)
{ return(pre.slice(0, pos1) + ins1 + pre.slice(pos1, pos2) + ins2 + pre.slice(pos2)); }

/*
italic.addEventListener("mousedown", (event) => {
    fItalic = !fItalic;
    event.preventDefault();
    console.log(textfield.innerHTML, start, end);
    
    if(start != end)
    {
        textfield.innerHTML = InsertFormat(textfield.innerHTML, "<i>", "</i>", start, end);
        console.log("DONE", )
    }
    else
    {
        console.log(window.getSelection())
    }
})

bold.addEventListener("mousedown", (event) => {
    fBold = !fBold;
    event.preventDefault(); 
    console.log(start, end);
})

underline.addEventListener("mousedown", (event) => {
    fUnderline = !fUnderline;
    event.preventDefault(); 
    console.log(start, end);
})

size.addEventListener("change", (event) => {
    //OPEN INPUT TO SELECT SIZE
    event.preventDefault(); 
    console.log(sizePX);
    sizePX = size.value;
    sizePX = sizePX < 72 ? sizePX : 72;
    sizePX = sizePX > 8 ? sizePX : 8;
    textfield.style.fontSize = sizePX.toString() + 'px';
})

increase.addEventListener("click", () => {
    event.preventDefault(); 
    sizePX = sizePX < 72 ? parseInt(sizePX) + STEP : sizePX;
    textfield.style.fontSize = sizePX.toString() + 'px';
})

decrease.addEventListener("click", () => {
    event.preventDefault(); 
    sizePX = sizePX > 8 ? sizePX - STEP : sizePX;
    textfield.style.fontSize = sizePX.toString() + 'px';
})
/*
document.addEventListener('selectionchange', () => {
    if (document.activeElement === textfield) {
        sel = window.getSelection();
        if(sel.rangeCount > 0)
        {
            range = sel.getRangeAt(0);
        }
        start = range.startOffset;
        end = range.endOffset;
        console.log("RANGE", start, end);
    }
});

//START

window.addEventListener('load', () => {
    textfield.style.fontSize = DEFAULTSIZE.toString() + 'px';
})*/

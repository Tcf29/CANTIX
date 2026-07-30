// import './bootstrap';

//modal
let modal=document.querySelector("#modal");
let btnClose=document.querySelector("#btn-close");
let openModal=document.querySelector("#openModal");
openModal?.addEventListener("click",()=>{
    modal?.classList.remove("hidden");
    modal?.classList.add("flex");
});
btnClose?.addEventListener("click",()=>{
    modal?.classList.remove("flex");
    modal?.classList.add("hidden");
})

// end modal

// modal2
let modal1=document.querySelector("#modal1");
let btnClose1=document.querySelector("#btn-close1");
btnClose1?.addEventListener("click",()=>{
    modal1?.classList.remove("flex");
    modal1?.classList.add("hidden");
})

// end modal 2
// MENU COLLAPSE
let data=document.querySelectorAll('[data-bs-target]');
data?.forEach((element)=>{
    element.addEventListener("click",()=>{
       let value=element.dataset.bsTarget;
       value=value.slice(1);
       let eltDom=document.getElementById(`${value}`);
       if(eltDom.classList.contains("flex")){
        eltDom.classList.remove("flex");
        eltDom.classList.add("hidden");
       }else{
        eltDom.classList.remove("hidden");
        eltDom.classList.add("flex");
       }
    })
});
// END MENU COLLAPSE

// DRAG AND DROP
let drag=document.getElementById("photo-dropzone");
let fileInput=document.getElementById("photo");
let btn=document.getElementById("select-photo");
let image=document.getElementById("preview");
drag?.addEventListener("dragover",(e)=>{
e.preventDefault();
drag.classList.remove("border-gray-300");
drag.classList.add("border-[#F39C12]");
})
drag?.addEventListener("dragleave",(e)=>{
    e.preventDefault();
    drag.classList.remove("border-[#F39C12]");
    drag.classList.add("border-gray-300");
});
drag?.addEventListener("drop",(e)=>{
    e.preventDefault();
    if(!image.classList.remove("hidden")){
        drag.classList.remove("border-[#F39C12]");
        drag.classList.add("border-[#27AE60]");
    }
    const file=e.dataTransfer.files[0];
    image.src=URL.createObjectURL(file);
    image.onload=()=>{
        URL.revokeObjectURL(image.src);
    }
    image.classList.remove("hidden"); 
    setTimeout(()=>{
     let boolean=image.classList.remove("hidden")?true:false;
    if(!boolean){
       drag.classList.remove("border-[#27AE60]");
      drag.classList.add("border-gray-300");
    }
    },1000); 
    // fileInput.files=file;
    // const reader=new FileReader();
    // reader.onload=()=>{
    //     image.src=reader.result;
    // }
    // reader.readAsDataURL(file);
})

btn?.addEventListener("click",()=>{
    fileInput.click();
});

fileInput?.addEventListener("change",()=>{
    const file=fileInput.files[0];
    if(file){
        image.src=URL.createObjectURL(file);
        image.onload=()=>{
            URL.revokeObjectURL(image.src);
        }
        image.classList.remove("hidden");
    }
});

// END DRAG AND DROP

// MODAL TICKET
let buttonsOpen=document.querySelectorAll('[data-click]');
let buttonsClose=document.querySelectorAll('[data-close]');
buttonsOpen?.forEach((buttonOpen)=>{
    buttonOpen.addEventListener("click",()=>{
        let modalId=buttonOpen.dataset.click;
        let modal=document.querySelector(`${modalId}`);
        modal.classList.remove("hidden");
        modal.classList.add("flex");
    });
});

buttonsClose?.forEach((buttonClose)=>{
buttonClose.addEventListener("click",()=>{
        let modalId=buttonClose.dataset.close;
        let modal=document.querySelector(`${modalId}`);
        modal.classList.remove("flex");
        modal.classList.add("hidden");
    });
});
// END MODAL TICKET
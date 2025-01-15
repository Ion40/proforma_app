const d = document;
let contador = 0, numArt = 2;

d.addEventListener('DOMContentLoaded', () => {
});

d.addEventListener('click', (e) => { 
    if (e.target.matches('#btnInertRow')) {
        let elemento = d.querySelector('.clonElement'),
            parent = d.getElementById("clonParent"),
            span = d.createElement("span"),
            clon = elemento.cloneNode(true); 
        
        span.classList.add("badge","badge-circle", "badge-danger", "ms-2","spanDelete");
        span.style.cursor = 'pointer'
        span.id = `${contador}`;
        span.innerText = "❌";

        clon.id = `element${contador}`;
        clon.querySelectorAll('input').value = '';
        clon.insertAdjacentElement("beforeend",span);
        parent.insertAdjacentElement("beforeend",clon);
        contador++;
        numArt++;
    }

    if(e.target.matches(`.spanDelete`)){
        let numero = 1;
        nestedChild = d.getElementById(`element${e.target.id}`);
        nestedChild.remove();
      
        nestedChild.firstElementChild.classList.remove("numArt");
        for (let index = 0; index < d.querySelectorAll(".numArt").length; index++) {
            d.querySelectorAll(".numArt")[index].innerText = `#${numero}`
            d.querySelectorAll(".numArt")[index].nextElementSibling.setAttribute("data-order",numero);
            numero++;
        }
            
        numArt = numero;
    }
});
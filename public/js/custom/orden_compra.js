const d = document;
let contador = 0, numArt = 2;
const selectProductos = document.querySelector("#ddlproductos");
const selectListas = document.querySelector("#ddlListaPrecios");

function renderListas() {
    const choices = new Choices(selectListas, {
        placeholder: true,
        searchEnabled: true, // Habilitar búsqueda
        placeholderValue: 'Seleccione una lista',
        searchPlaceholderValue: 'Escribe para buscar...',
        noResultsText: 'No se encontraron resultados',
        itemSelectText: 'Presiona para seleccionar',
        loadingText: 'Cargando...',
        noChoicesText: 'No hay opciones para seleccionar',
        maxItemCount: 5,
        searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
    })

    fetch(api_listas, {
        method: "POST",
        headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                    "X-Requested-With": "fetch"
                }
    }) // Cambia la URL por la de tu API
    .then(response => response.json())
        .then(data => {
        // Transforma los datos al formato esperado
        const opciones = data.map(item => ({
            value: item.id, // Clave "value" esperada por Choices.js
            label: item.nombre, // Clave "label" esperada por Choices.js
        }));

        // Limpia las opciones actuales
        choices.clearChoices();

        // Agrega las opciones obtenidas desde la API
        choices.setChoices(opciones, 'value', 'label', true);

    })
        .catch(error => {
        console.error('Error al cargar datos:', error);
        // Muestra un mensaje de error
        choices.setChoices(
            [{ value: '', label: 'Error al cargar opciones', disabled: true }],
            'value',
            'label',
            true
        );
    });
}

selectListas.addEventListener('search', function (event) {
    const searchTerm = event.detail.value; // Valor ingresado por el usuario

    // Realizar una búsqueda dinámica
    fetch(api_listas, {
        method: "POST",
        headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                    "X-Requested-With": "fetch"
        },
        body: JSON.stringify({ q: searchTerm })
    }) // Cambia esta URL según tu API
        .then(response => response.json())
        .then(data => {
        // Transforma los datos al formato esperado
        const opciones = data.map(item => ({
            value: item.id, // Clave "value" esperada por Choices.js
            label: item.nombre, // Clave "label" esperada por Choices.js
        }));

            console.log(opciones);

        // Limpia las opciones actuales
        choices.clearChoices();

        // Agrega las opciones obtenidas desde la API
        choices.setChoices(opciones, 'value', 'label', true);

    })
        .catch(error => {
        console.error('Error al cargar datos:', error);
        // Muestra un mensaje de error
        choices.setChoices(
            [{ value: '', label: 'Error al cargar opciones', disabled: true }],
            'value',
            'label',
            true
        );
    });
});

selectListas.addEventListener('change', function (event) {
    const selectedValue = event.detail.value;
    renderProductos(selectedValue);
});

function renderProductos(idLista) {
    const choices = new Choices(selectProductos, {
        placeholder: true,
        searchEnabled: true, // Habilitar búsqueda
        placeholderValue: 'Seleccione un producto',
        searchPlaceholderValue: 'Escribe para buscar...',
        noResultsText: 'No se encontraron resultados',
        itemSelectText: 'Presiona para seleccionar',
        loadingText: 'Cargando...',
        noChoicesText: 'No hay opciones para seleccionar',
        maxItemCount: 5,
        searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
    })

    fetch(api_productos, {
        method: "POST",
        headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                    "X-Requested-With": "fetch"
        },
        body: JSON.stringify({ idLista: idLista })
    }) // Cambia la URL por la de tu API
    .then(response => response.json())
        .then(data => {
        // Transforma los datos al formato esperado
        // const opciones = data.map(item => ({
        //     value: item.id, // Clave "value" esperada por Choices.js
        //     label: item.nombre, // Clave "label" esperada por Choices.js
            // }));

            data.forEach(producto => {
                const opciones = new Option(producto.nombre, producto.id);
                opciones.setAttribute('data-precio', producto.precio_unitario);
                selectProductos.add(opciones);
            });

            //console.log(opciones);

        // Limpia las opciones actuales
        choices.clearChoices();

        // Agrega las opciones obtenidas desde la API
        choices.setChoices([...selectProductos.options], 'value', 'label', true);

    })
        .catch(error => {
        console.error('Error al cargar datos:', error);
        // Muestra un mensaje de error
        choices.setChoices(
            [{ value: '', label: 'Error al cargar opciones', disabled: true }],
            'value',
            'label',
            true
        );
    });

}
  // Escuchar el evento de búsqueda
selectProductos.addEventListener('search', function (event) {
    const searchTerm = event.detail.value; // Valor ingresado por el usuario

    // Realizar una búsqueda dinámica
    fetch(api_productos, {
        method: "POST",
        headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                    "X-Requested-With": "fetch"
        },
        body: JSON.stringify({
            idLista: selectListas.value,
            q: searchTerm
        })
    }) // Cambia esta URL según tu API
        .then(response => response.json())
        .then(data => {
        // Transforma los datos al formato esperado
        const opciones = data.map(item => ({
            value: item.id, // Clave "value" esperada por Choices.js
            label: item.nombre, // Clave "label" esperada por Choices.js
        }));

            console.log(opciones);

        // Limpia las opciones actuales
        choices.clearChoices();

        // Agrega las opciones obtenidas desde la API
        choices.setChoices(opciones, 'value', 'label', true);

    })
        .catch(error => {
        console.error('Error al cargar datos:', error);
        // Muestra un mensaje de error
        choices.setChoices(
            [{ value: '', label: 'Error al cargar opciones', disabled: true }],
            'value',
            'label',
            true
        );
    });
});

selectProductos.addEventListener('change', function (event) {

})

d.addEventListener('DOMContentLoaded', () => {
    renderListas();
    // $("#ddlproductos").select2({
    //     language: "es",
    //     placeholder: 'Seleccione un producto',
    //     width: '100%',
    //     allowClear: true,
    //     ajax: {
	// 		 	url: api_productos,
	// 		 	dataType: 'json',
	// 		 	type: "POST",
	// 		 	quietMillis: 100,
    //             headers: header,
	// 		 	data: function(params) {
	// 		 		return {
	// 		 			'q': params.term
	// 		 		};
	// 		 	},
	// 		 	processResults: function(data) {
    //                 return {
    //                     results: data.map(function(item) {
    //                         return {
    //                             id: item.id_producto,
    //                             text: item.nombre // Ajusta según el campo que quieres mostrar
    //                         };
    //                     })
    //                 };
    //             },
	// 		 	cache: true
	// 		 }
    // }).trigger('change.select2');
});


d.addEventListener('click', (e) => {
    if (e.target.matches('#btnInertProd')) {
        let parent = d.getElementById("clonParent"),
            span = d.createElement("span");

        span.classList.add("badge","badge-circle", "badge-danger", "ms-2","spanDelete");
        span.style.cursor = 'pointer'
        span.id = `${contador}`;
        span.innerHTML = `<a id="${contador}" class="spanDelete" href="javascript:void(0)">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="${contador}" class="feather feather-trash align-middle spanDelete text-danger"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
        </a>`;

        let clon = `<tr id="element${contador}">
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="Cantidad"></td>
                        <td><input type="text" class="form-control form-control-sm" disabled placeholder="Código"></td>
                        <td><input type="text" class="form-control form-control-sm" disabled placeholder="Descripción"></td>
                        <td><input type="text" class="form-control form-control-sm" disabled placeholder="UM"></td>
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="Precio Unitario" step="0.01"></td>
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="IVA" step="0.01"></td>
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="Descuento" step="0.01"></td>
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="Total" step="0.01"></td>
                        <td>${span.outerHTML}</td>
                    </tr>`;
        //clon.insertAdjacentHTML("beforeend",span);
        parent.innerHTML += clon;
        contador++;
        numArt++;
    }

    if(e.target.matches(`.spanDelete`)){
        let numero = 1;
        let nestedChild = d.getElementById(`element${e.target.id}`);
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

const d = document;
let contador = 0, numArt = 2;
const selectProductos = document.querySelector("#ddlproductos");
const selectListas = document.querySelector("#ddlListaPrecios");
const selectDepartamento = document.querySelector("#ddlDepartamento");
const selectMunicipios = document.querySelector("#ddlMunicipios");
const selectClientes = document.querySelector("#ddlClientes");
const selectTip = document.querySelector("#id_tipo_envio");
let debounceTimer; //retrasa la ejecución de la búsqueda hasta que el usuario deja de escribir por un breve período de tiempo (por ejemplo, 300 ms).

const choicesListas = new Choices(selectListas, {
    placeholder: true,
    searchEnabled: true, // Habilitar búsqueda
    removeItemButton: true, // Si tienes opciones seleccionables múltiples.
    placeholderValue: 'Seleccione una lista',
    searchPlaceholderValue: 'Escribe para buscar...',
    noResultsText: 'No se encontraron resultados',
    itemSelectText: 'Presiona para seleccionar',
    loadingText: 'Cargando...',
    noChoicesText: 'No hay opciones para seleccionar',
    maxItemCount: 5,
    searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
});

const choices = new Choices(selectProductos, {
    placeholder: true,
    removeItemButton: true, // Si tienes opciones seleccionables múltiples.
    searchEnabled: true, // Habilitar búsqueda
    placeholderValue: 'Seleccione un producto',
    searchPlaceholderValue: 'Escribe para buscar...',
    noResultsText: 'No se encontraron resultados',
    itemSelectText: 'Presiona para seleccionar',
    loadingText: 'Cargando...',
    noChoicesText: 'No hay opciones para seleccionar',
    maxItemCount: 5,
    searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
    shouldSort: false, // Evitar ordenamiento automático
    allowHTML: true
});

const choicesDepartamentos = new Choices(selectDepartamento, {
        placeholder: true,
        removeItemButton: true, // Si tienes opciones seleccionables múltiples.
        searchEnabled: true, // Habilitar búsqueda
        placeholderValue: 'Seleccione una lista',
        searchPlaceholderValue: 'Escribe para buscar...',
        noResultsText: 'No se encontraron resultados',
        itemSelectText: 'Presiona para seleccionar',
        loadingText: 'Cargando...',
        noChoicesText: 'No hay opciones para seleccionar',
        maxItemCount: 5,
        searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
});

const choicesMunicipios = new Choices(selectMunicipios, {
    placeholder: true,
    searchEnabled: true, // Habilitar búsqueda
    removeItemButton: true, // Si tienes opciones seleccionables múltiples.
    placeholderValue: 'Seleccione un municipio',
    searchPlaceholderValue: 'Escribe para buscar...',
    noResultsText: 'No se encontraron resultados',
    itemSelectText: 'Presiona para seleccionar',
    loadingText: 'Cargando...',
    noChoicesText: 'No hay opciones para seleccionar',
    maxItemCount: 5,
    searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
});

const choicesClientes = new Choices(selectClientes, {
    placeholder: true,
    searchEnabled: true, // Habilitar búsqueda
    removeItemButton: true, // Si tienes opciones seleccionables múltiples.
    placeholderValue: 'Seleccione un cliente',
    searchResultLimit: 50, // Limitar la cantidad de resultados
    // searchChoices: false,
    searchPlaceholderValue: 'Escribe para buscar...',
    noResultsText: 'No se encontraron resultados',
    itemSelectText: 'Presiona para seleccionar',
    loadingText: 'Cargando...',
    noChoicesText: 'No hay opciones para seleccionar',
    // maxItemCount: 5,
    searchFloor: 4, // Buscar después de escribir al menos 2 caracteres
});

const choicesTip = new Choices(selectTip, {
    placeholder: true,
    searchEnabled: true, // Habilitar búsqueda
    removeItemButton: true, // Si tienes opciones seleccionables múltiples.
    placeholderValue: 'Seleccione un tipo de envio',
    searchResultLimit: 50, // Limitar la cantidad de resultados
    // searchChoices: false,
    searchPlaceholderValue: 'Escribe para buscar...',
    noResultsText: 'No se encontraron resultados',
    itemSelectText: 'Presiona para seleccionar',
    loadingText: 'Cargando...',
    noChoicesText: 'No hay opciones para seleccionar',
    // maxItemCount: 5,
    searchFloor: 4, // Buscar después de escribir al menos 2 caracteres
});

d.getElementById('date').addEventListener('change', (e) => {
    const selectedDate = new Date(d.getElementById('date').value);
    const formattedDate = selectedDate.toISOString().split('T')[0];
    e.target.value = formattedDate;
});

d.addEventListener('DOMContentLoaded', () => {
    flatpickr(".flatpickr-minimum", {
        locale: "es",
        dateFormat: "Y-m-d",
        time_24hr: true,
        minDate: "today", // No permite fechas pasadas
        onClose: function(selectedDates, dateStr, instance) {
            if (!dateStr) {
                instance.clear(); // Limpia si no hay una fecha seleccionada
            }
        },
    });
    function renderMunicipios(id_departamento, callback) {

        fetch(api_municipios, {
            method: "POST",
            headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                        "X-Requested-With": "fetch"
            },
            body: JSON.stringify({ id_departamento: id_departamento })
        }) // Cambia la URL por la de tu API
        .then(response => response.json())
            .then(data => {
            // Transforma los datos al formato esperado
            const opciones = data.map(item => ({
                value: item.id, // Clave "value" esperada por Choices.js
                label: item.municipio, // Clave "label" esperada por Choices.js
            }));

            // Limpia las opciones actuales
            choicesMunicipios.clearChoices();

            // Agrega las opciones obtenidas desde la API
                choicesMunicipios.setChoices(opciones, 'value', 'label', true);
                if (callback) {
                    callback();
                }

        })
            .catch(error => {
            console.error('Error al cargar datos:', error);
            // Muestra un mensaje de error
            choicesMunicipios.setChoices(
                [{ value: '', label: 'Error al cargar opciones', disabled: true }],
                'value',
                'label',
                true
            );
        });
    }

    function renderListas() {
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
        choicesListas.clearChoices();

        // Agrega las opciones obtenidas desde la API
        choicesListas.setChoices(opciones, 'value', 'label', true);

    })
        .catch(error => {
        console.error('Error al cargar datos:', error);
        // Muestra un mensaje de error
        choicesListas.setChoices(
            [{ value: '', label: 'Error al cargar opciones', disabled: true }],
            'value',
            'label',
            true
        );
    });
    }

    function renderDepartamentos() {

        fetch(api_departamentos, {
            method: "POST",
            headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                        "X-Requested-With": "fetch"
            }
            // body: JSON.stringify({ idLista: idLista })
        }) // Cambia la URL por la de tu API
        .then(response => response.json())
            .then(data => {
            // Transforma los datos al formato esperado
            const opciones = data.map(item => ({
                value: item.id, // Clave "value" esperada por Choices.js
                label: item.name, // Clave "label" esperada por Choices.js
            }));

            // Limpia las opciones actuales
            choicesDepartamentos.clearChoices();

            // Agrega las opciones obtenidas desde la API
            choicesDepartamentos.setChoices(opciones, 'value', 'label', true);

        })
            .catch(error => {
            // Muestra un mensaje de error
            choicesDepartamentos.setChoices(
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
            choicesListas.clearChoices();

            // Agrega las opciones obtenidas desde la API
            choicesListas.setChoices(opciones, 'value', 'label', true);

        })
            .catch(error => {
            console.error('Error al cargar datos:', error);
            // Muestra un mensaje de error
            choicesListas.setChoices(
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
            const opciones = data.map(item => ({
                value: item.id, // Clave "value" esperada por Choices.js
                label: item.nombre, // Clave "label" esperada por Choices.js
                customProperties: {
                    precio: item.precio,
                    um: item.um
                }
            }));

            console.log('Opciones generadas:', opciones);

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

    function renderClientes(idVendedor,idRol) {

        fetch(api_get_clientes, {
            method: "POST",
            headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                        "X-Requested-With": "fetch"
            },
            body: JSON.stringify({ idVendedor: idVendedor, idRol: idRol,page:1})
        }) // Cambia la URL por la de tu API
        .then(response => response.json())
            .then(data => {
            // Transforma los datos al formato esperado
            const opciones = data.map(item => ({
                value: item.id, // Clave "value" esperada por Choices.js
                label: item.name, // Clave "label" esperada por Choices.js
                 customProperties: {
                    comercial: item.comercial,
                    telefono: item.telefono,
                    direccion: item.direccion,
                    tipo_cliente: item.tipo_cliente,
                    code: item.code,
                    departamento: item.departamento,
                    municipio: item.municipio,
                 }
            }))

            // Limpia las opciones actuales
            choicesClientes.clearChoices();

            // Agrega las opciones obtenidas desde la API
            choicesClientes.setChoices(opciones, 'value', 'label', true);

        })
            .catch(error => {
            console.error('Error al cargar datos:', error);
            // Muestra un mensaje de error
            choicesClientes.setChoices(
                [{ value: '', label: 'Error al cargar opciones', disabled: true }],
                'value',
                'label',
                true
            );
        });

    }

    renderListas();
    renderDepartamentos();
    renderMunicipios();
    renderClientes(d.getElementById('vendedor').value,d.getElementById('rol').value);

    selectDepartamento.addEventListener('change', () => {
        choicesMunicipios.clearStore();
        renderMunicipios(selectDepartamento.value);
    });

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
                label: item.nombre, // Clave "label" esperada por Choices.js,
                customProperties: {
                    precio: item.precio,
                    um: item.um
                }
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
    // Obtener la opción seleccionada
        const selectedItem = choices.getValue(true); // Obtiene el objeto seleccionado
        if (selectedItem) {
            // Acceder a customProperties del ítem seleccionado
            let precio = choices.getValue().customProperties.precio; // Manejo seguro con `?.`
            console.log('Precio del producto seleccionado:', choices.getValue().customProperties);
            d.getElementById('precioTxt').value = Number(precio).toFixed(2);
        } else {
            console.log('No se seleccionó ningún elemento.');
        }
    })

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

    selectMunicipios.addEventListener('search', function (event) {
        const searchTerm = event.detail.value; // Valor ingresado por el usuario
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            // Realizar una búsqueda dinámica
            fetch(api_municipios, {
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
                    label: item.municipio, // Clave "label" esperada por Choices.js
                }));

                    console.log(opciones);

                // Limpia las opciones actuales
                choicesMunicipios.clearChoices();

                // Agrega las opciones obtenidas desde la API
                choicesMunicipios.setChoices(opciones, 'value', 'label', true);

            })
                .catch(error => {
                console.error('Error al cargar datos:', error);
                // Muestra un mensaje de error
                choicesMunicipios.setChoices(
                    [{ value: '', label: 'Error al cargar opciones', disabled: true }],
                    'value',
                    'label',
                    true
                );
            });
        },500);
    });

    selectClientes.addEventListener('change', function (event) {
        let codigo =choicesClientes.getValue().customProperties.code;
        let telefono = choicesClientes.getValue().customProperties.telefono;
        let nombre = choicesClientes.getValue().label;
        let comercial = choicesClientes.getValue().customProperties.comercial;
        let direccion = choicesClientes.getValue().customProperties.direccion;
        let tipo = choicesClientes.getValue().customProperties.tipo_cliente;
        let departamento = choicesClientes.getValue().customProperties.departamento;
        let municipio = choicesClientes.getValue().customProperties.municipio;

        d.getElementById('codigo').value = codigo;
        d.getElementById('telefono').value = telefono;
        d.getElementById('nombreComercial').value = comercial;
        d.getElementById('dueno').value = nombre;
        d.getElementById('direccion').value = direccion;
        d.getElementById('tipo').value = tipo;
        choicesDepartamentos.setChoiceByValue(departamento);
        renderMunicipios(departamento, () => {
            choicesMunicipios.setChoiceByValue(municipio);
        });
    })

    d.addEventListener('click', (e) => {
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

                calculaTotal();
            }
    });


    d.getElementById('btnInertProd').addEventListener('click', (e) => {
        let codigo = choices.getValue().value;
        let precio = choices.getValue().customProperties.precio;
        let um = choices.getValue().customProperties.um;
        let Descripción = choices.getValue().label;
        let cantidad = d.getElementById("cantidad").value;
        //obtener valor de checkbox de descuento por name
        let descuento = d.querySelectorAll('input[name="descuentoCheck"]:checked');

        if (descuento.length > 0) {
            descuento = descuento[0].value;
        }

        addProduct(cantidad, codigo, Descripción, um, precio, descuento);
        calculaTotal();
    });
});

 /**
  *
  * Agregar un nuevo producto a la tabla de productos
  *
  * @param {number} cantidad Cantidad de productos
  * @param {string} codigo Codigo del producto
  * @param {string} Descripción Descripcion del producto
  * @param {string} um Unidad de medida del producto
  * @param {number} precio Precio del producto
  */
function addProduct(...args) {
    let parent = d.getElementById("clonParent"),
    span = d.createElement("span");
    let [cantidad, codigo, Descripción, um, precio, descuento] = args;
    let descuentoValue = d.getElementById("descuentoValue").value;

    //Validaciones

    //Validar si hay descuento y si se ingreso un valor
    if (descuento.length === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Seleccione una opcion de descuento',
            allowOutsideClick: false,
        })
    } else if (descuentoValue == 0 && descuento === "si") {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Ingrese un valor de descuento',
            allowOutsideClick: false,
        })
    } else {
        //Validar si se ingreso una cantidad
        if (cantidad > 0) {
            let IVA_value = 0.15;
            let total = (cantidad * precio).toFixed(2);
            let descuentoVal = descuento === "si"
                ? (descuentoValue / 100) * total
                : 0;
             let IVA = (total - descuentoVal) * IVA_value;

            span.classList.add("badge", "badge-circle", "badge-danger", "ms-2", "spanDelete");
            span.style.cursor = 'pointer'
            span.id = `${contador}`;
            span.innerHTML = `<a id="${contador}" class="spanDelete" href="javascript:void(0)">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="${contador}" class="feather feather-trash align-middle spanDelete text-danger"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            </a>`;

            let clon = `<tr id="element${contador}">
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="Cantidad" value="${cantidad}"></td>
                            <td><input type="text" value="${codigo}" class="form-control form-control-sm" disabled placeholder="Código"></td>
                            <td><input type="text" class="form-control form-control-sm" disabled placeholder="Descripción" value="${Descripción}"></td>
                            <td><input type="text" class="form-control form-control-sm" disabled placeholder="UM" value="${um}"></td>
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="Precio Unitario" step="0.01" value="${precio}"></td>
                            <td style="display: none"><input type="number" class="form-control form-control-sm iva" disabled placeholder="IVA" step="0.01" value="${IVA.toFixed(2)}"></td>
                            <td><input type="number" class="form-control form-control-sm descuento" disabled placeholder="Descuento" step="0.01" value="${descuentoVal.toFixed(2)}"></td>
                            <td><input type="number" class="form-control form-control-sm total" disabled placeholder="Total" step="0.01" value="${total}"></td>
                            <td>${span.outerHTML}</td>
                        </tr>`;
            //clon.insertAdjacentHTML("beforeend",span);
            parent.innerHTML += clon;
            contador++;
            numArt++;

            //Limpiar campos
            d.getElementById("cantidad").value = "";
            d.getElementById("descuentoValue").value = "";
            d.getElementById("precioTxt").value = "";
            d.querySelectorAll('input[name="descuentoCheck"]:checked')[0].checked = false;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Debe ingresar una cantidad',
                allowOutsideClick: false,
                text: 'La cantidad debe ser mayor a 0',
            })
        }
    }
 }

/**
 * Calcula el total de la orden de compra
 *
 * Suma los valores de todas las filas de la tabla de productos
 * y actualiza los campos de subtotal, IVA, descuento y total
 *
 */

function calculaTotal() {
    let total = 0;
    let iva = 0;
    let descuento = 0;
    let subtotal = 0;

    for (let index = 0; index < d.querySelectorAll(".total").length; index++) {
        total += parseFloat(d.querySelectorAll(".total")[index].value);
        iva += parseFloat(d.querySelectorAll(".iva")[index].value);
        descuento += parseFloat(d.querySelectorAll(".descuento")[index].value);
    }

    d.getElementById("subtotal").value = total;
    d.getElementById("iva").value = iva;
    d.getElementById("descuento").value = descuento;
    d.getElementById("Total").value = total - descuento + iva;
}

function guardarOrdenCompra() {
    const divForm = d.querySelectorAll('#divForm input[type = "text"], textarea');
    // const ids = ["date", "vendedor", "codigo", "telefono","nombreComercial","dueno","direccion"];
    let tipoVenta = d.querySelectorAll('input[name="tipoVenta"]:checked');
    let form_data = {};

    // if (tipoVenta.length == 0) {
    //     Swal.fire({
    //         icon: 'warning',
    //         allowOutsideClick: false,
    //         text: 'Debe seleccionar un tipo de venta',
    //     });
    //     return;
    // }

    // if (choicesMunicipios.getValue(true) == "" ||  choicesMunicipios.getValue(true) == null) {
    //     Swal.fire({
    //         icon: 'warning',
    //         allowOutsideClick: false,
    //         text: 'Debe seleccionar un municipio',
    //     });
    //     return;
    // }
    //recorrer campos dentro de divForm

    divForm.forEach((element) => {
        element.classList.remove('is-invalid');
        // if (ids.includes(element.id) && element.value == "") {
        //     element.classList.add('is-invalid');
        //     Swal.fire({
        //         icon: 'warning',
        //         allowOutsideClick: false,
        //         text: 'Debe llenar todos los campos marcados con en rojo',
        //     })
        //     return;
        // }

        //llenar form_data
        form_data[element.id] = element.value;
        form_data.tipoVenta = tipoVenta.length == 0 ? null : tipoVenta[0].value;
        form_data.ddlDepartamentos = choicesDepartamentos.getValue().value;
        form_data.ddlMunicipios = choicesMunicipios.getValue().value;
        form_data.ddlClientes = choicesClientes.getValue().value;
        form_data.vendedor = d.getElementById('vendedor').value;
        form_data.rol = d.getElementById('rol').value;
        form_data.id_tipo_envio = choicesTip.getValue().value;
    });

    // recorrer tabla y almacenar los datos en array
    let productos = [], i = 0;
    let filas = d.querySelectorAll("#tblProductos tr");

    for (let index = 1; index < filas.length; index++) {
        let fila = filas[index];
        let cantidad = fila.querySelector('td:nth-child(1) input').value;
        let codigo = fila.querySelector('td:nth-child(2) input').value;
        let descripcion = fila.querySelector('td:nth-child(3) input').value;
        let um = fila.querySelector('td:nth-child(4) input').value;
        let precio = fila.querySelector('td:nth-child(5) input').value;
        let IVA = fila.querySelector('td:nth-child(6) input').value;
        let descuento = fila.querySelector('td:nth-child(7) input').value;
        let total = fila.querySelector('td:nth-child(8) input').value;

        productos[i] = {
            cantidad: cantidad,
            codigo: codigo,
            descripcion: descripcion,
            um: um,
            precio: precio,
            IVA: IVA,
            descuento: descuento,
            total: total
        }
        i++;
    }

    form_data.productos = JSON.stringify(productos);
    console.log(form_data);

    fetch(api_guardar, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
            "X-Requested-With": "fetch"
        },
        body: JSON.stringify(form_data)
    }).then(response => {
        return response.json();
    }).then(data => {
        console.log(data);
        if (data.success) {
            Swal.fire({
                icon: 'success',
                allowOutsideClick: false,
                text: 'Orden de compra guardada correctamente',
            }).then(() => {
                openPDF(data.id_orden);
            });
        } else {
            Object.keys(data.message).forEach((key) => {
                const input = d.querySelector(`#${key}`);
                if (input) {
                    input.classList.add('is-invalid');
                    const errorElement = input.nextElementSibling;
                    if (errorElement) {
                        errorElement.innerText = data.message[key];
                        errorElement.classList.add('text-danger');
                    }
                }
            })
            Swal.fire({
                icon: 'error',
                allowOutsideClick: false,
                text: `Error al guardar la orden de compra.
                       ${data.error}`,
            });
        }
    }).catch(error => {
        console.log(error);
    })
 }

//divForm
const btnGuardar = d.getElementById('btnGuardarProforma');
btnGuardar.addEventListener('click', guardarOrdenCompra);

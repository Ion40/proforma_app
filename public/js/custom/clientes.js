const d = document;
const btnNewClient = d.getElementById('btnNuevoCliente'),
    btnGuardarCliente = d.getElementById('btnGuardarCliente'),
    $modalInstance = new bootstrap.Modal(d.getElementById('modalClientes')),
    ddlDepartamentos = d.getElementById('departamento'),
    ddlMunicipio = d.getElementById('municipio'),
    ddlVendedores = d.getElementById('id_vendedor');
let debounceTimer;

    const choicesDepartamentos = new Choices(ddlDepartamentos, {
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

    const choicesMunicipios = new Choices(ddlMunicipio, {
        placeholder: true,
        removeItemButton: true, // Si tienes opciones seleccionables múltiples.
        searchEnabled: true, // Habilitar búsqueda
        placeholderValue: 'Seleccione un municipio',
        searchPlaceholderValue: 'Escribe para buscar...',
        noResultsText: 'No se encontraron resultados',
        itemSelectText: 'Presiona para seleccionar',
        loadingText: 'Cargando...',
        noChoicesText: 'No hay opciones para seleccionar',
        maxItemCount: 5,
        searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
    });

    const choicesVendedores = new Choices(ddlVendedores, {
        placeholder: true,
        removeItemButton: true, // Si tienes opciones seleccionables múltiples.
        searchEnabled: true, // Habilitar búsqueda
        placeholderValue: 'Seleccione un vendedor',
        searchPlaceholderValue: 'Escribe para buscar...',
        noResultsText: 'No se encontraron resultados',
        itemSelectText: 'Presiona para seleccionar',
        loadingText: 'Cargando...',
        noChoicesText: 'No hay opciones para seleccionar',
        maxItemCount: 5,
        searchFloor: 2, // Buscar después de escribir al menos 2 caracteres
    });

function inicializar_tabla() {
    $('#tblClientes').DataTable({
        language: language_datatable,
        destroy: true,
        processing: true,
        ajax: function (data, callback) {
            $.ajax({
                type: "POST",
                url: url_get,
                dataSrc: '',
                // data: {
                //     codigo_cliente: codigo_cliente,
                //     nombre_actual: nombre_actual,
                //     nombre_comercial: nombre_comercial,
                //     vendedor_asignado: vendedor_asignado,
                //     estatus: estatus,
                //     credito_maximo_aprobado: credito_maximo_aprobado,
                //     dias_maximo_credito: dias_maximo_credito,
                //     tipo_cliente: tipo_cliente
                // },
                headers: header,
                success: function (data) {
                    callback(data);
                },
                error: (xhr, error) => console.log("Error en la petición AJAX:", xhr,error)
            })
        },
        columns: [
            {data: "codigo_cliente"},
            {data: "nombre_actual"},
            {data: "nombre_comercial"},
            {data: "vendedor_asignado"},
            {data: "estatus"},
            {data: "credito_maximo_aprobado"},
            {data: "dias_maximo_credito"},
            { data: "tipo_cliente" },
            { data: "options", render: renderOptions }
        ]
    });
}

const renderOptions = (row,type,data) => {
    return `
        <div class="dropdown">
            <button class="btn btn-dark dropdown-toggle" type="button" id="${data.id}" data-bs-toggle="dropdown"
                data-bs-container="body" aria-expanded="false">
                opciones
            </button>
            <ul class="dropdown-menu" aria-labelledby="${data.id}">
                <li><a data-id="${data.id}" class="dropdown-item detallesCli" href="javascript:void(0);">Ver detalles</a></li>
                <li><a data-id="${data.id}" class="dropdown-item modificarCli" href="javascript:void(0);">Modificar</a></li>
                <li><a class="dropdown-item text-danger" href="javascript:void(0);">Dar de baja</a></li>
            </ul>
        </div>
    `;
 }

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

d.addEventListener('DOMContentLoaded', () => {
    inicializar_tabla();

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

    function renderVendedores() {
        fetch(api_vendedores, {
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
                label: item.name, // Clave "label" esperada por Choices.js
            }));

            // Limpia las opciones actuales
            choicesVendedores.clearChoices();

            // Agrega las opciones obtenidas desde la API
            choicesVendedores.setChoices(opciones, 'value', 'label', true);

        })
            .catch(error => {
            console.error('Error al cargar datos:', error);
            // Muestra un mensaje de error
            choicesVendedores.setChoices(
                [{ value: '', label: 'Error al cargar opciones', disabled: true }],
                'value',
                'label',
                true
            );
        });
    }

    renderDepartamentos();
    renderVendedores();

    ddlDepartamentos.addEventListener('change', () => {
        choicesMunicipios.clearStore();
        renderMunicipios(ddlDepartamentos.value);
    });
})

btnNewClient.addEventListener('click', () => {
    iterateInputs(true);
    d.getElementById('exampleModalLabel').innerText = 'Nuevo Cliente';
    d.getElementById('btnGuardarCliente').dataset.operation = 'create';
    d.querySelector(".modal-footer").children[0].style = "display: block";
    d.querySelector(".modal-footer").children[1].style = "display: block";
    $modalInstance.show();
});

 function iterateInputs(args) {
    args = args || false;
    let data = {};
    const inputs = d.querySelectorAll('#formCliente .form-control, .form-select');
    inputs.forEach(input => {
        if (args === true) {
            input.value = '';
        } else {
            data[input.id] = input.value;
        }
    });
    return data;
}

btnGuardarCliente.addEventListener('click', () => {
    let data = iterateInputs();
    data.option = d.getElementById('btnGuardarCliente').dataset.operation;
    console.log(data);

    fetch(api_store_client, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
            "X-Requested-With": "fetch"
        },
        body: JSON.stringify(data)
    }).then(response => {
        return response.json();
    }).then(data => {
        if (data.status === true) {
                Swal.fire({
                    icon: 'success',
                    allowOutsideClick: false,
                    text: data.message
                }).then(() => {
                    $modalInstance.hide();
                    location.reload();
                });
            } else {
                Object.keys(data.error).forEach(key => {
                    const input = d.querySelector(`#${key}`);
                    if (input) {
                        input.classList.add('is-invalid');
                        const errorElement = input.nextElementSibling;
                        if (errorElement) {
                            errorElement.innerText = data.error[key];
                            errorElement.classList.add('text-danger');
                        }
                    }
                });
                Swal.fire({
                    icon: 'error',
                    allowOutsideClick: false,
                    text: `${data.message}.`,
                });
            }
    })
    .catch(error => {
        console.log(error);
    });
});

function editClient(id, edit) {
    let url = url_get_by_id.replace(':id', id);
    let modalHeader = edit == true ? 'Modificar Cliente' : 'Detalle de Cliente';
        d.getElementById('exampleModalLabel').innerText = modalHeader;
        fetch(url, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": d.querySelector('meta[name="csrf_token"]').content,
                "X-Requested-With": "fetch"
            },
        }).then(response => {
            return response.json();
        }).then(data => {
            //crecorrer data y setear los inputs
            choicesDepartamentos.setChoiceByValue(data.id_departamento);
            renderMunicipios(data.id_departamento, () => {
                choicesMunicipios.setChoiceByValue(data.id_municipio);
            });
            d.getElementById("id").value = data.id;
            d.getElementById("codigo").value = data.codigo_cliente;
            d.getElementById("nombre").value = data.nombre_actual;
            d.getElementById("nombre_comercial").value = data.nombre_comercial;
            d.getElementById("tipo_cliente").value = data.tipo_cliente;
            d.getElementById("max_credito").value = data.credito_maximo_aprobado;
            d.getElementById("dias_credito").value = data.dias_maximo_credito;
            d.getElementById("direccion").value = data.direccion;
            d.getElementById("telefono").value = data.telefono;
            choicesVendedores.setChoiceByValue(data.vendedor_asignado);

            if (edit == true) {
                d.querySelector(".modal-footer").children[0].style = "display: block";
                d.querySelector(".modal-footer").children[1].style = "display: block";
            } else {
                d.querySelector(".modal-footer").children[0].style = "display: none";
                d.querySelector(".modal-footer").children[1].style = "display: none";
            }
            $modalInstance.show();
        })
        .catch(error => {
            console.log(error);
        });
}

d.addEventListener('click', e => {
    if (e.target.matches('.detallesCli')) {
        let id = e.target.dataset.id;
        editClient(id, false);
    }

    if (e.target.matches('.modificarCli')) {
        let id = e.target.dataset.id;
        d.getElementById('btnGuardarCliente').dataset.operation = 'update';
        editClient(id, true);
    }
});

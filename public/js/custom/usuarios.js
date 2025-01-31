const d = document;
const btnAddUser = d.getElementById('btnNuevoUsuario'),
    btnGuardar = d.getElementById('btnGuardarUsuario'),
    $modalInstance = new bootstrap.Modal(d.getElementById('modalUsuario'));

    function inicializar_tabla() {
        $('#dataTable').DataTable({
            language: language_datatable
        });
    }
d.addEventListener('DOMContentLoaded', () => {
    inicializar_tabla();
})

btnAddUser.addEventListener('click', () => {
    iterateInputs(true);
    //mostrar modal
    d.getElementById('exampleModalLabel').innerText = 'Nuevo Usuario';
    d.getElementById('btnGuardarUsuario').dataset.operation = 'create';
    $modalInstance.show();
});

function iterateInputs(args) {
    args = args || false;
    let data = {};
    const inputs = d.querySelectorAll('#formUsuario .form-control, .form-select');
    inputs.forEach(input => {
        if (args === true) {
            input.value = '';
        } else {
            data[input.id] = input.value;
        }
    });
    return data;
}

btnGuardar.addEventListener('click', () => {
    let data = iterateInputs();
    data.option = d.getElementById('btnGuardarUsuario').dataset.operation;
    fetch(api_store_user, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': d.querySelector('meta[name="csrf_token"]').content,
            'X-Requested-With': 'fetch'
        },
        body: JSON.stringify(data)
    })
        .then(response => {
            return response.json();
        })
        .then(data => {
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
        .catch(error => console.error(`error: ${error}`));
    // $modalInstance.hide();
});

function editUser(id) {
    let url = url_get_user.replace(':id', id);
        d.getElementById('exampleModalLabel').innerText = 'Modificar Usuario';
    fetch(url, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': d.querySelector('meta[name="csrf_token"]').content,
            'X-Requested-With': 'fetch'
        }
    })
        .then(response => {
            return response.json();
        })
        .then(data => {
            d.getElementById("name").value = data.name;
            d.getElementById("id").value = data.id;
            d.getElementById("email").value = data.email;
            d.getElementById("roles").value = data.id_rol;
            d.getElementById("password").setAttribute('readonly', true);
            d.getElementById("password_confirmation").setAttribute('readonly', true);
            $modalInstance.show();
        })
        .catch(error => console.error(`error: ${error}`));
}

d.querySelectorAll('.modificarCli').forEach(btn => {
    btn.addEventListener('click', () => {
        let id = btn.dataset.id;
        d.getElementById('btnGuardarUsuario').dataset.operation = 'update';
        editUser(id);
    });
});

function bajaUser(param) {
    //PREGUNTAR SI ESTA SEGURO DE DAR DE BAJA CON SWEET ALERT
    Swal.fire({
        title: '¿Estas seguro de dar de baja este usuario?',
        text: "No podras revertir esta accion!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#212529',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, dar de baja!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(api_baja_user, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': d.querySelector('meta[name="csrf_token"]').content,
            'X-Requested-With': 'fetch'
        },
        body: JSON.stringify({ id: param })
    })
        .then(response => {
            return response.json();
        })
        .then(data => {
            if (data.status === true) {
                Swal.fire({
                    icon: 'success',
                    allowOutsideClick: false,
                    text: data.message
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    allowOutsideClick: false,
                    text: `${data.message}.`,
                });
             }
        })
        .catch(error => console.error(`error: ${error}`));
        }
    })
 }

 d.querySelectorAll(".bajaUser").forEach(btn => {
    btn.addEventListener('click', () => {
        bajaUser(btn.dataset.id);
        console.log(btn.dataset.id);
    });
});

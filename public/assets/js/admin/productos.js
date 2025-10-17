$(function () {

    const csrf = $("meta[name='csrf-token']").attr('content');

    let modal = new bootstrap.Modal(document.getElementById('modal-formulario'), {
        // keyboard: false,
        backdrop: 'static'
    })


    const baseUrl = window.location.origin;

    let tablaProductos = $('#tabla-productos').DataTable(
        {
            processing: true,
            serverSide: true,
            ajax: '/productos',
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.3.4/i18n/es-ES.json'
            },
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'nombre_producto',
                    name: 'nombre_producto'
                },
                {
                    data: 'precio_producto',
                    name: 'precio_producto'
                },
                {
                    data: 'stock_producto',
                    name: 'stock_producto'
                },
                {
                    data: 'estado_producto',
                    name: 'estado_producto'
                },
                {
                    data: 'categoria_id',
                    name: 'categoria_id'
                },
                {
                    data: 'acciones',
                    name: 'acciones'
                },

            ],


        }
    ).on('draw', function () {

        $('.btn-cambiar-estado').off('click').on('click', function (e) {
            e.preventDefault();

            let boton = $(this)


            let estadoProducto = boton.attr('data-status');

            $.ajax({
                url: boton.val(),
                type: 'PATCH',
                data: {
                    _token: csrf,
                    estado_producto: estadoProducto == 'ACTIVO' ? 'INACTIVO' : 'ACTIVO'
                }
            })
                .done(function (respuesta) {
                    Swal.fire(respuesta.success);
                    tablaProductos.ajax.reload();
                })


        })



        $('.btn-editar').off('click').on('click', function (e) {
            e.preventDefault();

            let boton = $(this)

            $.get(boton.attr('href'))
                .done(function (respuesta) {

                    console.log(respuesta);
                    modal.show();
                    $("#contenido-modal").html(respuesta.html);

                    dropzone = new Dropzone("div.my-dropzone", {
                        url: "/file/post",
                        acceptedFiles: '.png,.jpg,.jpeg,.webp',
                        autoProcessQueue: false,
                        addRemoveLinks: true,
                    });
                })



        });




        $('.btn-eliminar').off('click').on('click', function (e) {
            e.preventDefault();


            let boton = $(this)


            Swal.fire({
                title: "Esta usted Seguro?",
                text: "Desea eliminar el Registro?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, eliminarlo!"
            }).then((result) => {

                if (result.isConfirmed) {

                    $.post(boton.attr('href'), {
                        _method: 'DELETE',
                        _token: csrf
                    }).done(function (respuesta) {

                        Swal.fire({
                            title: "Producto Eliminado!",
                            text: "El producto ha sido eliminado correctamente.",
                            icon: "success"
                        });

                        tablaProductos.ajax.reload();

                    }).fail(function () {
                        alert("error del servidor");
                    });



                }

            });

        })







        console.log("tabla recargada");
    })





    let dropzone = null;

    $(document).on('click', '.boton-evento', function (e) {
        e.preventDefault();

        let url = $(this).attr('href');

        // alert(url);

        $.get(url)
            .done(function (data) {

                modal.show();
                $("#contenido-modal").html(data.html);

                setTimeout(() => {

                    dropzone = new Dropzone("div.my-dropzone", {
                        url: "/file/post",
                        acceptedFiles: '.png,.jpg,.jpeg',
                        autoProcessQueue: false,
                        addRemoveLinks: true,
                    });

                }, 500);

            });


    })


    $(document).on('submit', "#formulario-producto", function (e) {
        e.preventDefault();

        let datos = new FormData(this);

        dropzone.files.forEach(imagen => {

            datos.append('imagenes[]', imagen);

        });

        let method = $(this).attr('method');

        let url = $(this).attr('action');
        $.ajax({
            type: method,
            url: url,
            data: datos,
            processData: false,
            contentType: false,
        }).done(function (respuesta) {

            alert(respuesta.success)

            modal.hide();
            dropzone = null;


            tablaProductos.ajax.reload();

        }).fail(respuesta => {
            alert("error del servidor")
        })


        console.log(dropzone);







    })




});

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Ajax Full App</title>

    {{-- bootstrap cdn --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    {{-- jquery cdn --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    {{-- font awesome cdn --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <div class="container ps-5 pe-5">
        <div class="card mt-5">
            <div class="card-header">
                <h4>Laravel Ajax Crud App</h4>
            </div>
            <div class="card-body">
                <button class="mb-3 btn btn-success" data-bs-toggle="modal" data-bs-target="#createProduct"><i
                        class="fa-solid fa-plus"></i> Add Products</button>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="productList"></tbody>
                </table>
            </div>

            @include('products.create_modal')
            @include('products.edit_modal')

        </div>
    </div>



    {{-- Ajax Script --}}
    <script>
        $(document).ready(function() {

            fetchProducts();

            //view products
            function fetchProducts() {
                $.ajax({
                    type: "GET",
                    url: "/products",
                    dataType: 'json',
                    success: function(response) {
                        let row = '';
                        $.each(response.products, function(key, product) {
                            row += `
                        <tr>
                            <td>${product.id}</td>
                            <td>${product.image ? `<img src="/uploads/products/${product.image}" width="60">`: 'No Image'} </td>
                            <td>${product.name}</td>
                            <td>${product.price}</td>
                            <td>${product.description}</td>
                            <td>
                                <button data-id="${product.id}" class="btn btn-sm btn-primary edit-product"><i class="fa-regular fa-pen-to-square"></i> Edit</button>
                                <button data-id="${product.id}" class="btn btn-sm btn-danger delete-product"><i class="fa-solid fa-trash"></i> Delete</button>
                            </td>
                        </tr>
                        `;
                        });

                        $("#productList").html(row);

                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            }


            //create products
            $(".create-product").click(function() {

                let formData = new FormData();
                formData.append('name', $('#name').val());
                formData.append('price', $('#price').val());
                formData.append('description', $('#description').val());
                formData.append('image', $('#image')[0].files[0]);
                formData.append('_token', $("meta[name='csrf-token']").attr("content"));

                $(".error-message").remove();

                $.ajax({
                    type: "POST",
                    url: "/products",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.errors) {
                            $.each(response.errors, function(key, value) {
                                $("#" + key).after(
                                    '<div class="text-danger error-message">' +
                                    value[0] + '</div>'
                                );
                            });
                        } else {
                            $("#createProduct").modal("hide");
                            fetchProducts();
                        }
                    }
                });


                // preview image
                $("#image").change(function() {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $("#preview-image")
                            .attr("src", e.target.result)
                            .removeClass("d-none");
                    };
                    reader.readAsDataURL(this.files[0]);
                });


                // create modal reset
                $('#createProduct').on('show.bs.modal', function() {

                    document.getElementById('createProductForm').reset();

                    $('#preview-image')
                        .attr('src', '')
                        .addClass('d-none');

                    $('.error-message').remove();
                });

            });


            //edit products
            $("body").on("click", ".edit-product", function() {

                let id = $(this).data("id");

                $.ajax({
                    type: "GET",
                    url: "/products/" + id,
                    dataType: "json",
                    success: function(response) {

                        $("#product-id").val(response.product.id);
                        $("#name-edit").val(response.product.name);
                        $("#price-edit").val(response.product.price);
                        $("#description-edit").val(response.product.description);

                        if (response.product.image) {
                            $("#image-preview-edit")
                                .attr("src", "/uploads/products/" + response.product.image)
                                .show();
                        } else {
                            $("#image-preview-edit")
                                .attr("src", "")
                                .hide();
                        }

                        $("#editProduct").modal("show");
                    }
                });

                // Replace Preview When New Image Is Selected
                $("#image-edit").on("change", function() {

                    if (this.files && this.files[0]) {

                        let reader = new FileReader();

                        reader.onload = function(e) {
                            $("#image-preview-edit")
                                .attr("src", e.target.result)
                                .show();
                        };

                        reader.readAsDataURL(this.files[0]);
                    }
                });

            });



            //update products
            $(".update-product").click(function() {

                let formData = new FormData();
                formData.append('name', $('#name-edit').val());
                formData.append('price', $('#price-edit').val());
                formData.append('description', $('#description-edit').val());

                if ($('#image-edit')[0].files.length > 0) {
                    formData.append('image', $('#image-edit')[0].files[0]);
                }

                formData.append('_token', $("meta[name='csrf-token']").attr("content"));
                formData.append('_method', 'PUT');

                $(".error-message").remove();

                $.ajax({
                    type: "POST",
                    url: "/products/" + $("#product-id").val(),
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $("#editProduct").modal("hide");
                        fetchProducts();
                    }
                });
            });



            //delete products
            $("body").on("click", ".delete-product", function() {

                let id = $(this).attr("data-id");

                if (confirm("Are You Sure to Delete?")) {
                    $.ajax({
                        type: "DELETE",
                        url: "/products/" + id,
                        dataType: 'json',
                        data: {
                            _token: $("meta[name='csrf-token']").attr("content")
                        },
                        success: function(response) {
                            fetchProducts();
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                }
            });

        });
    </script>

</body>

</html>

<!-- edit products modal -->
<div class="modal fade" id="editProduct" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <input type="hidden" id="product-id">

                    <div class="mb-3">
                        <label>Product Image: </label><br>
                        <img id="image-preview-edit" src="" width="100" class="border mb-2">
                    </div>
                    <div class="mb-3">
                        <label for="name">Image</label>
                        <input type="file" id="image-edit" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name-edit">
                    </div>
                    <div class="mb-3">
                        <label for="price">Price</label>
                        <input type="text" class="form-control" name="price" id="price-edit">
                    </div>
                    <div class="mb-3">
                        <label for="description">Description</label>
                        <textarea type="text" class="form-control" name="description" id="description-edit"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary update-product">Update</button>
            </div>
        </div>
    </div>
</div>

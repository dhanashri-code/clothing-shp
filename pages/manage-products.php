<?php include('../config/db.php'); // adjust path if needed 
$editMode = false;
$editProduct = null;

if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $editRes = mysqli_query($conn, "SELECT * FROM products WHERE id = $editId");
    $editProduct = mysqli_fetch_assoc($editRes);
    $editMode = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../css/manage_product.css">
</head>
<body>
    <!-- navbar -->
<?php
$basePath = '';
include("navbar.php");
?>

<br/>
<div class="container-fluid">
    <div class="table-wrapper">
        <div class="table-title">
            <div class="row">
                <div class="col-sm-6">
                    <h2>Manage <b>Products</b></h2>
                </div>
                <div class="col-sm-6">
                    <a href="#addProductModal" class="btn btn-success" data-toggle="modal">
    <i class="material-icons">add</i> Add New Product
</a>

                </div>
            </div>
        </div>

        <!-- Product Table -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price (₹)</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
               <?php
$result = mysqli_query($conn, "SELECT * FROM products");
$i = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $catId = $row['category_id'];
    $catRes = mysqli_query($conn, "SELECT name FROM categories WHERE id = $catId");
    $catRow = mysqli_fetch_assoc($catRes);
    $catName = $catRow ? $catRow['name'] : 'Unknown';

    echo "<tr>";
    echo "<td>{$i}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['price']}</td>";
    echo "<td>{$row['description']}</td>";
    echo "<td>{$catName}</td>";
    echo "<td><img src='../assets/images/{$row['image']}' width='60' height='60'></td>";
    echo "<td>
    <a href='manage-products.php?edit={$row['id']}' class='btn btn-sm btn-primary'>Edit</a> 
    <a href='../actions/delete_product.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this product?');\" class='btn btn-sm btn-danger'>Delete</a>
         </td>";

    $i++;
}
?>

            </tbody>
        </table>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../actions/add_product.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Add Product</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input name="name" type="text" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input name="price" type="number" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
        <option value="">Select Category</option>
        <?php
        $catQuery = mysqli_query($conn, "SELECT * FROM categories");
        while ($cat = mysqli_fetch_assoc($catQuery)) {
            echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
        }
        ?>
    </select>
</div>
                <div class="form-group">
    <label>Stock Quantity</label>
    <input name="stock" type="number" class="form-control" required>
</div>


                    <div class="form-group">
                        <label>Image</label>
                        <input name="image" type="file" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($editMode && $editProduct): ?>
<div id="editProductModal" class="modal show" tabindex="-1" style="display:block; overflow-y:auto; background: rgba(0,0,0,0.5);">
   
<div class="modal-dialog">
        <div class="modal-content">
            <form action="../actions/edit_product.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Product</h4>
                    <a href="manage-products.php" class="close">&times;</a>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input name="name" type="text" class="form-control" required value="<?= $editProduct['name'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input name="price" type="number" class="form-control" required value="<?= $editProduct['price'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required><?= $editProduct['description'] ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php
                            $catQuery = mysqli_query($conn, "SELECT * FROM categories");
                            while ($cat = mysqli_fetch_assoc($catQuery)) {
                                $selected = ($editProduct['category_id'] == $cat['id']) ? 'selected' : '';
                                echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
    <label>Stock Quantity</label>
    <input name="stock" type="number" class="form-control" required value="<?= $editProduct['stock'] ?>">
</div>

                    <div class="form-group">
                        <label>Current Image</label><br>
                        <img src="../assets/uploads/<?= $editProduct['image'] ?>" width="60"><br><br>
                        <label>Change Image (optional)</label>
                        <input name="image" type="file" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="manage-products.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
            

</div>
<?php endif; ?>

</body>
</html>

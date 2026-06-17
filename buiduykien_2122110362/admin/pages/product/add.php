<?php
require('../lib/file.php');
 $u = new Upload();
 $sql_parent = "SELECT * FROM category WHERE parent = ? AND trash = ?";
 $result_parent = $f->getAll($sql_parent, [0, 0]);

 if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['image'];
    $image = 'temp.jpg'; 

    if($file['size'] !=0 ){
        $targetDir = '../asset/image_product/';
        $uploadName = $u->uploadImage($file, $targetDir);
        if($uploadName){
            $image = $uploadName;
        }
    }

    $product = [
        'product_name' => $_POST['product_name'],
        'slug'         => $_POST['slug'],
        'cat_id'       => $_POST['parent_category'],
        'description'  => $_POST['description'],
        'price'        => $_POST['price'],
        'image'        => $image
    ];

    // Kiểm tra trùng tên
    // $message = $f->checkExist('product', 'product_name', $product['product_name']);
    $message = $f->checkExist('product', 'product_name', $productName, $id);

    if ($message == 1) {
        $f->addRecord('product', $product);
        header('Location: ' . ADMIN_PATH . 'page=list_product');
        exit();
    } else {
        echo "<script>alert('$message')</script>";
    }
 }

?>
<div class="container my-5">
<h1 class="mb-4">Thêm Sản Phẩm</h1>

<form method="POST" enctype="multipart/form-data" action="<?= ADMIN_PATH ?>page=product_add">

  <div class="mb-3">
    <label class="form-label">Tên Sản Phẩm</label>
    <input type="text" class="form-control" name="product_name" id="product_name" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Slug</label>
    <input type="text" class="form-control" name="slug" id="slug" required>
  </div>
  <script>
                    function slugify(text) {
                        return text
                            .toLowerCase()
                            .normalize('NFD')
                            .replace(/[\u0300-\u036f]/g, '')
                            .replace(/đ/g, 'd')
                            .replace(/[^a-z0-9\s-]/g, '')
                            .trim()
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-');
                    }

                    document.querySelector('input[name="product_name"]').addEventListener('input', function () {
                        document.getElementById('slug').value = slugify(this.value);
                    });
                    </script>

  <div class="mb-3">
    <label class="form-label">Danh Mục</label>
    <select class="form-control" name="parent_category" required>
      <option value="" disabled selected>---- Danh mục ----</option>
      <?php
        $sql = "SELECT * FROM category WHERE status = 1 AND trash = 0";
        $cats = $f->getAll($sql);
        if (!empty($cats)):
          foreach ($cats as $value):
      ?>
        <option value="<?= $value['id'] ?>">
          <?= htmlspecialchars($value['category_name']) ?>
        </option>
      <?php
          endforeach;
        endif;
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea class="form-control" name="description"></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Giá</label>
    <input type="number" class="form-control" name="price" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Hình ảnh</label>
    <input type="file" class="form-control" name="image">
  </div>

  <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
</form>
</div>

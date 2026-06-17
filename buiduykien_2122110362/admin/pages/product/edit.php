<?php
$id = $_GET['id'] ?? 0;

// Lấy sản phẩm
$sql = "SELECT * FROM product WHERE id = ?";
$product = $f->getOne($sql, [$id]);

if (!$product) {
    header("Location: " . ADMIN_PATH . "page=list_product");
    exit();
}

// Submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productName = trim($_POST['product_name']);
    $slug        = trim($_POST['slug']);
    $categoryId  = (int)$_POST['category_id'];
    $description = trim($_POST['description']);
    $price       = (int)$_POST['price'];
    $hasSale     = (int)$_POST['has_sale'];
    $salePrice   = $hasSale === 1 ? (int)$_POST['sale_price'] : 0;
    $status      = (int)$_POST['status'];

  if ($productName !== $product['product_name']) {
    $check = $f->checkExist('product', 'product_name', $productName);
    if ($check !== 1) {
       echo "<script>
    alert('$check');
    window.location.href = '" . ADMIN_PATH . "page=product_edit&id=$id';
</script>";
exit();
    }
}

    $updateData = [
        'product_name' => $productName,
        'slug'         => $slug,
        'cat_id'       => $categoryId,
        'description'  => $description,
        'price'        => $price,
        'sale_price'   => $salePrice,
        'status'       => $status,
        'image'        => $product['image'],
    ];

    // Upload ảnh mới
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
        require '../lib/file.php';
        $u = new Upload();
        $targetDir = '../asset/image_product/';
        $uploadName = $u->uploadImage($_FILES['image'], $targetDir);
        if ($uploadName) {
            $updateData['image'] = $uploadName;
        }
    }

    // Update DB
    $f->editRecord('product', $id, $updateData);

    header("Location: " . ADMIN_PATH . "page=list_product");
    exit();
}
?>

<!-- ================= HTML ================= -->

<div class="container my-5">
<h2>Chỉnh sửa sản phẩm</h2>

<form method="POST" enctype="multipart/form-data" class="w-50">

    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" id= "product_name" name="product_name" class="form-control"
               value="<?= htmlspecialchars($product['product_name']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Slug</label>
        <input type="text" id= "slug" name="slug" class="form-control"
               value="<?= htmlspecialchars($product['slug']) ?>" required>
    </div>
    <script>
function slugify(text) {
  return text
    .toLowerCase()
    .normalize('NFD')                     // split accented characters
    .replace(/[\u0300-\u036f]/g, '')     // remove accents
    .replace(/đ/g, 'd')                  // Vietnamese đ
    .replace(/[^a-z0-9\s-]/g, '')        // remove special chars
    .trim()
    .replace(/\s+/g, '-')                // replace spaces with -
    .replace(/-+/g, '-');                // collapse multiple -
}

const categoryInput = document.getElementById('product_name');
const slugInput = document.getElementById('slug');

categoryInput.addEventListener('input', function () {
  slugInput.value = slugify(this.value);
});
</script>

    <div class="mb-3">
        <label>Danh mục</label>
        <select name="category_id" class="form-control" required>
            <?php
            $cats = $f->getAll("SELECT * FROM category WHERE status=1 AND trash=0");
            foreach ($cats as $cat) {
                $selected = $product['cat_id'] == $cat['id'] ? 'selected' : '';
                echo "<option value='{$cat['id']}' $selected>{$cat['category_name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>

    <div class="mb-3">
        <label>Hình ảnh</label>
        <input type="file" name="image" class="form-control">
        <?php if ($product['image']) : ?>
            <img src="../asset/image_product/<?= $product['image'] ?>" width="80">
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Giá gốc</label>
        <input type="number" name="price" class="form-control"
               value="<?= $product['price'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Giảm giá</label>
        <select name="has_sale" id="has_sale" class="form-select">
            <option value="0" <?= $product['sale_price'] <= 0 ? 'selected' : '' ?>>Không giảm</option>
            <option value="1" <?= $product['sale_price'] > 0 ? 'selected' : '' ?>>Có giảm</option>
        </select>
    </div>

    <div class="mb-3" id="saleBox">
        <label>Giá khuyến mãi</label>
        <input type="number" name="sale_price" class="form-control"
               value="<?= $product['sale_price'] > 0 ? $product['sale_price'] : '' ?>">
    </div>

    <div class="mb-3">
        <label>Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= $product['status']==1?'selected':'' ?>>Hiển thị</option>
            <option value="0" <?= $product['status']==0?'selected':'' ?>>Ẩn</option>
        </select>
    </div>

    <button class="btn btn-primary">Lưu thay đổi</button>
    <a href="<?= ADMIN_PATH ?>page=list_product" class="btn btn-secondary">Quay lại</a>
</form>
</div>

<!-- ================= JAVASCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const hasSale = document.getElementById("has_sale");
    const saleBox = document.getElementById("saleBox");

    function toggleSale() {
        saleBox.style.display = hasSale.value === "1" ? "block" : "none";
        if (hasSale.value === "0") {
            saleBox.querySelector("input").value = "";
        }
    }

    toggleSale();
    hasSale.addEventListener("change", toggleSale);
});
</script>

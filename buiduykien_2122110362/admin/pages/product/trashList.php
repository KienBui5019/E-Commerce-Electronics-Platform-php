<?php
// Lấy sản phẩm trong thùng rác
$sql = "SELECT * FROM product WHERE trash = ?";
$result_trash = $f->getAll($sql, [1]);

// Lấy danh mục
$sql_cat = "SELECT id, category_name FROM category WHERE trash = 0";
$categories = $f->getAll($sql_cat);

// Tạo MAP cat_id => category_name
$categoryMap = [];
foreach ($categories as $cat) {
    $categoryMap[$cat['id']] = $cat['category_name'];
}
?>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="container-fluid">

      <h2 class="text-center mb-4">Thùng rác sản phẩm</h2>

      <a href="<?= ADMIN_PATH ?>page=list_product" class="btn btn-primary mb-3">
        Quay về danh sách
      </a>

      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Danh sách sản phẩm đã xóa</h4>

          <table class="table table-bordered table-hover align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Giá giảm</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
              </tr>
            </thead>

            <tbody>
            <?php if (!empty($result_trash)): ?>
              <?php foreach ($result_trash as $row): ?>
                <tr>
                  <td><?= $row['id'] ?></td>

                  <!-- Ảnh -->
                  <td>
                    <?php if (!empty($row['image'])): ?>
                      <img src="../asset/image_product/<?= htmlspecialchars($row['image']) ?>"
                           width="70"
                           style="object-fit:cover;border-radius:4px;">
                    <?php else: ?>
                      <span class="text-muted">Không ảnh</span>
                    <?php endif; ?>
                  </td>

                  <td><?= htmlspecialchars($row['product_name']) ?></td>

                  <!-- Danh mục -->
                  <td>
                    <?= isset($categoryMap[$row['cat_id']])
                        ? htmlspecialchars($categoryMap[$row['cat_id']])
                        : '<span class="text-muted">Không xác định</span>' ?>
                  </td>

                  <td><?= number_format($row['price']) ?> đ</td>

                  <td>
                    <?= ($row['sale_price'] > 0)
                        ? number_format($row['sale_price']) . ' đ'
                        : '<span class="text-muted">Không giảm</span>' ?>
                  </td>

                  <td>
                    <?= $row['status'] == 1
                        ? '<span class="badge bg-success">Hiển thị</span>'
                        : '<span class="badge bg-secondary">Ẩn</span>' ?>
                  </td>

                  <td>
                    <a href="<?= ADMIN_PATH ?>page=product_restore&id=<?= $row['id'] ?>"
                       class="btn btn-sm btn-warning"
                       onclick="return confirm('Phục hồi sản phẩm này?')">
                      Phục hồi
                    </a>

                    <a href="<?= ADMIN_PATH ?>page=product_del&id=<?= $row['id'] ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Xóa vĩnh viễn sản phẩm này?')">
                      Xóa
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center">
                  Thùng rác trống. Không có gì để tiếc.
                </td>
              </tr>
            <?php endif; ?>
            </tbody>

          </table>
        </div>
      </div>

    </div>
  </div>
</div>

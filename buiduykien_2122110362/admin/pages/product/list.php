<?php
require '../lib/paginator.php';
$p = new Paginator();

// Trang hiện tại
$page = isset($_GET['currentPage']) ? (int)$_GET['currentPage'] : 1;
if ($page < 1) $page = 1;

// Số sản phẩm mỗi trang
$limit = 5;
$offset = ($page - 1) * $limit;

// Đếm tổng sản phẩm chưa xóa
$sql_all = "SELECT COUNT(*) AS total FROM product WHERE trash = 0";
$totalRow = $f->getOne($sql_all);
$total_rows = $totalRow['total'];

// Cấu hình phân trang
$config = [
    'base_url'   => ADMIN_PATH . "page=list_product",
    'total_rows' => $total_rows,
    'per_page'   => $limit,
    'cur_page'   => $page
];
$p->init($config);

// Lấy sản phẩm THEO TRANG (QUAN TRỌNG)
$sql = "SELECT * FROM product WHERE trash = 0 LIMIT $offset, $limit";
$result = $f->getAll($sql);

// Lấy danh mục
$sql_cat = "SELECT * FROM category WHERE trash = 0";
$categories = $f->getAll($sql_cat);

$categoryMap = [];
foreach ($categories as $cat) {
    $categoryMap[$cat['id']] = $cat['category_name'];
}

// Đếm thùng rác
$sql_trash = "SELECT id FROM product WHERE trash = 1";
$result_trash = $f->getAll($sql_trash);
$number_of_trash = is_array($result_trash) ? count($result_trash) : 0;
?>





<div class="main-panel">
  <div class="content-wrapper">
    <div class="container-fluid">
      <h2 class="text-center mb-4">Quản lý sản phẩm</h2>

      <a href="<?= ADMIN_PATH ?>page=product_add" class="btn btn-primary mb-3">Thêm</a>
      <a href="<?= ADMIN_PATH ?>page=product_trashList" class="btn btn-primary mb-3">
        Thùng rác (<?= $number_of_trash ?>)
      </a>

      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Danh sách sản phẩm</h4>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Sản phẩm</th>
                <th>Hình ảnh</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Giảm giá</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
             

            <?php if (!empty($result)): ?>
              <?php foreach ($result as $row): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['product_name']) ?></td>
                 <td>
                    <img src="../asset/image_product/<?=$row['image']?>"  width="80">
                </td>
                  <td><?= htmlspecialchars($categoryMap[$row['cat_id']] ?? 'Không xác định') ?></td>
                  <td><?= number_format($row['price']) ?> đ</td>
                  <td>
                    <?= $row['sale_price'] > 0
                        ? number_format($row['sale_price']) . ' đ'
                        : 'Không giảm giá'; ?>
                  <td>
                    <?= $row['status'] == 1
                        ? '<span class="badge badge-success">Hiển thị</span>'
                        : '<span class="badge badge-danger">Ẩn</span>'; ?>
                  </td>
                  <td>
                    <a href="<?= ADMIN_PATH ?>page=product_edit&id=<?= $row['id'] ?>"
                       class="btn btn-sm btn-warning">Sửa</a>
                    <a href="<?= ADMIN_PATH ?>page=product_trash&id=<?= $row['id'] ?>"
                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"
                       class="btn btn-sm btn-danger">Xóa</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center">Không có dữ liệu</td>
              </tr>
            <?php endif; ?>
            </tbody>
            
          </table>
 <?= $p->createLinks(); ?>
        </div>
      </div>
    </div>
  </div>
</div>

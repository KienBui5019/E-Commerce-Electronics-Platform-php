<?php
// Lấy tất cả danh mục chưa xóa
$sql = "SELECT * FROM category WHERE trash = ?";
$result = $f->getAll($sql, [0]);

// Tạo map id => category_name để dễ tra cứu danh mục cha
$categoryMap = [];
foreach ($result as $cat) {
    $categoryMap[$cat['id']] = $cat['category_name'];
}

$sql_trash = "SELECT id FROM category WHERE trash = ?";
$result_trash = $f->getAll($sql_trash, [1]);
$number_of_trash = count($result_trash);
 ?>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="container-fluid">
      <h2 class="text-center mb-4">Quản lý danh mục</h2>

      <a href="<?= ADMIN_PATH ?>page=cat_add" class="btn btn-primary mb-3">Thêm</a>
          <a href="<?= ADMIN_PATH ?>page=cat_listTrash" class="btn btn-primary mb-3">Thùng rác(<?= $number_of_trash ?>)</a>


      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Danh sách danh mục</h4>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Danh mục</th>
                <th>Danh mục cha</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($result)): ?>
                <?php foreach ($result as $row): ?>
                  <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td>
                      <?php
                      // Nếu parent = 0 => NULL, ngược lại tra tên danh mục cha
                      if ($row['parent'] == 0) {
                          echo '<span class="text-muted">___</span>';
                      } else {
                          echo htmlspecialchars($categoryMap[$row['parent']] ?? 'Không xác định');
                      }
                      ?>
                    </td>
                    <td>
                      <?php
                      if ($row['status'] == 1) {
                          echo '<span class="badge badge-success">Hiển thị</span>';
                      } else {
                          echo '<span class="badge badge-danger">Ẩn</span>';
                      }
                      ?>
                    </td>
                    <td>
                     <a href="<?= ADMIN_PATH ?>page=cat_edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                      <a href="<?= ADMIN_PATH ?>page=cat_trash&id=<?= $row['id'] ?>"
                         onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')"
                         class="btn btn-sm btn-danger">Xóa</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center">Không có dữ liệu</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
</div>

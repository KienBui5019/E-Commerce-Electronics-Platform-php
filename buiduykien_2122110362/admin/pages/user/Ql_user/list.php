<?php
require '../lib/paginator.php';
$p = new Paginator();

// 1. Xử lý phân trang
$page = isset($_GET['currentPage']) ? (int)$_GET['currentPage'] : 1;
if ($page < 1) $page = 1;

$limit = 5; // Số người dùng mỗi trang
$offset = ($page - 1) * $limit;

// 2. Đếm tổng số người dùng (không nằm trong thùng rác)
$sql_all = "SELECT COUNT(*) AS total FROM user WHERE trash = 0";
$totalRow = $f->getOne($sql_all);
$total_rows = $totalRow['total'];

// 3. Cấu hình Paginator
$config = [
    'base_url'   => ADMIN_PATH . "page=list_user",
    'total_rows' => $total_rows,
    'per_page'   => $limit,
    'cur_page'   => $page
];
$p->init($config);

// 4. Lấy danh sách người dùng theo trang
$sql = "SELECT * FROM user WHERE trash = 0 LIMIT $offset, $limit";
$result = $f->getAll($sql);

// 5. Đếm số người dùng trong thùng rác
$sql_trash = "SELECT id FROM user WHERE trash = 1";
$result_trash = $f->getAll($sql_trash);
$number_of_trash = is_array($result_trash) ? count($result_trash) : 0;
?>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="container-fluid">
      <h2 class="text-center mb-4">Quản lý người dùng</h2>

      <div class="mb-3">
          <a href="<?= ADMIN_PATH ?>page=user_add" class="btn btn-primary">Thêm người dùng</a>
          <a href="<?= ADMIN_PATH ?>page=user_trashList" class="btn btn-danger">
            Thùng rác (<?= $number_of_trash ?>)
          </a>
      </div>

      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Danh sách thành viên</h4>

          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr class="table-primary text-center">
                  <th>ID</th>
                  <th>Ảnh</th>
                  <th>Họ tên / Email</th>
                  <th>Điện thoại</th>
                  <th>Địa chỉ</th>
                  <th>Vai trò</th>
                  <th>Trạng thái</th>
                  <th>Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($result)): ?>
                  <?php foreach ($result as $row): ?>
                    <tr>
                      <td class="text-center"><?= $row['id'] ?></td>
                      <td class="text-center">
                        <img src="../asset/img_avatar/<?= !empty($row['avatar']) ? $row['avatar'] : 'default-user.png' ?>" 
                             alt="avatar" width="50" height="50" style="border-radius: 50%;">
                      </td>
                      <!-- <?php echo "Tên file: " . $row['avatar']; ?> -->
                      <td>
                        <strong><?= htmlspecialchars($row['name']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                      </td>
                      <td><?= htmlspecialchars($row['phone']) ?></td>
                      <td><?= htmlspecialchars($row['address']) ?></td>
                      <td class="text-center">
                        <?php if ($row['role'] == 'admin'): ?>
                            <span class="badge badge-primary">Quản trị</span>
                        <?php else: ?>
                            <span class="badge badge-info">Khách hàng</span>
                        <?php endif; ?>
                      </td>
                      <td class="text-center">
                        <?php if ($row['status'] == 1): ?>
                            <span class="badge badge-success">Hoạt động</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Khóa</span>
                        <?php endif; ?>
                      </td>
                      <td class="text-center">
                        <a href="<?= ADMIN_PATH ?>page=user_edit&id=<?= $row['id'] ?>" 
                           class="btn btn-sm btn-warning" title="Sửa">
                           <i class="fa fa-pencil"></i>
                        </a>
                        <a href="<?= ADMIN_PATH ?>page=user_trash&id=<?= $row['id'] ?>" 
                           onclick="return confirm('Đưa người dùng này vào thùng rác?')"
                           class="btn btn-sm btn-danger" title="Xóa">
                           <i class="fa fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="7" class="text-center">Chưa có người dùng nào.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          
          <div class="mt-4">
            <?= $p->createLinks(); ?>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
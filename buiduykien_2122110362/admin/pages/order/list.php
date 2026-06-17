<?php
// 1. Lấy danh sách đơn hàng dựa trên các cột thực tế trong ảnh
// Cột ngày đặt là 'order_date', bảng là 'orders'
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = $f->getAll($sql);

// Vì bảng chưa có cột trash, chúng ta tạm thời bỏ qua phần đếm thùng rác
$number_of_trash = 0; 
?>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="container-fluid">
      <h2 class="text-center mb-4">Quản lý đơn hàng</h2>

      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="card-title">Danh sách đơn hàng hiện có</h4>

          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
              <thead>
                <tr class="table-primary text-center">
                  <th>ID</th>
                  <th>Mã đơn hàng</th>
                  <th>ID Khách</th>
                  <th>Địa chỉ giao hàng</th>
                  <th>Tổng tiền</th>
                  <th>Ngày đặt</th>
                  <th>Trạng thái</th>
                  <th>Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($result)): ?>
                  <?php foreach ($result as $row): ?>
                    <tr>
                      <td class="text-center"><?= $row['id'] ?></td>
                      <td class="text-center fw-bold text-primary"><?= htmlspecialchars($row['order_code']) ?></td>
                      <td class="text-center"><?= $row['user_id'] ?></td>
                      <td><?= htmlspecialchars($row['address']) ?></td>
                      <td class="text-end text-danger fw-bold">
                        <?= number_format($row['total'], 0, ',', '.') ?>đ
                      </td>
                      <td class="text-center">
                        <?= date('d/m/Y', strtotime($row['order_date'])) ?>
                      </td>
                      <td class="text-center">
    <?php 
        switch($row['delivery']) {
            case 0: 
                echo '<span class="badge badge-warning text-dark">Chờ xử lý</span>'; 
                break;
            case 1: 
                echo '<span class="badge badge-info text-white">Đang giao hàng</span>'; 
                break;
            case 2: 
                echo '<span class="badge badge-success">Đã hoàn thành</span>'; 
                break;
            case 3: 
                echo '<span class="badge badge-danger">Đã hủy</span>'; 
                break;
            default: 
                echo '<span class="badge badge-secondary">Không xác định</span>';
        }
    ?>
</td>
                      <td class="text-center">
                        <a href="<?= ADMIN_PATH ?>page=order_detail&id=<?= $row['id'] ?>" 
                           class="btn btn-sm btn-info" title="Xem chi tiết">
                           <i class="fa fa-eye"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="8" class="text-center">Chưa có đơn hàng nào trong hệ thống.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
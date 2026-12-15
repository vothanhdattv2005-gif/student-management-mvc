<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
<div class="d-flex justify-content-between align-items-center mb-3"><h4>DANH SÁCH LỚP</h4>
<?php if ($_SESSION['user']['role'] === 'admin'): ?><a class="btn btn-success" href="index.php?action=class-create">+ Thêm lớp</a><?php endif; ?></div>
<?php if ($message): ?><div class="alert alert-info"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<div class="table-responsive"><table class="table table-striped table-hover border align-middle"><thead class="table-dark"><tr><th>Mã lớp</th><th>Tên lớp</th><th>Chuyên ngành</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach ($classes as $c): ?><tr><td><?= htmlspecialchars($c['class_code']) ?></td><td><?= htmlspecialchars($c['class_name']) ?></td><td><?= htmlspecialchars($c['major_name']) ?></td><td>
<a class="btn btn-info btn-sm" href="index.php?action=students&amp;class_code=<?= rawurlencode($c['class_code']) ?>">Sinh viên</a>
<?php if ($_SESSION['user']['role'] === 'admin'): ?>
<a class="btn btn-warning btn-sm" href="index.php?action=class-edit&amp;id=<?= rawurlencode($c['class_code']) ?>">Sửa</a>
<form class="d-inline" method="post" action="index.php?action=class-delete&amp;id=<?= rawurlencode($c['class_code']) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa lớp này?')"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['class_csrf']) ?>"><button class="btn btn-danger btn-sm">Xóa</button></form>
<?php endif; ?></td></tr><?php endforeach; ?>
<?php if (!$classes): ?><tr><td colspan="4">Chưa có lớp nào.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

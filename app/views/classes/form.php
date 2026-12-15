<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2"><div class="card shadow"><div class="card-header bg-primary text-white"><h4><?= $editing ? 'CẬP NHẬT LỚP' : 'THÊM LỚP MỚI' ?></h4></div><div class="card-body">
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="index.php?action=<?= $editing ? 'class-edit&amp;id=' . rawurlencode($data['class_code']) : 'class-create' ?>">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['class_csrf']) ?>">
<div class="mb-3"><label class="form-label" for="class_code">Mã lớp</label><input id="class_code" name="class_code" class="form-control" maxlength="15" required value="<?= htmlspecialchars($data['class_code']) ?>" <?= $editing ? 'readonly' : '' ?>></div>
<div class="mb-3"><label class="form-label" for="class_name">Tên lớp</label><input id="class_name" name="class_name" class="form-control" maxlength="100" required value="<?= htmlspecialchars($data['class_name']) ?>"></div>
<div class="mb-3"><label class="form-label" for="major_code">Chuyên ngành</label><select id="major_code" name="major_code" class="form-select" required><option value="">-- Chọn chuyên ngành --</option><?php foreach ($majors as $m): ?><option value="<?= htmlspecialchars($m['major_code']) ?>" <?= $data['major_code'] === $m['major_code'] ? 'selected' : '' ?>><?= htmlspecialchars($m['major_name']) ?></option><?php endforeach; ?></select></div>
<button class="btn btn-success">Lưu lớp</button> <a class="btn btn-secondary" href="index.php?action=classes">Hủy bỏ</a></form></div></div></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

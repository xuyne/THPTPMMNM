<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-tags mr-2"></i>Danh sách danh mục</h2>
    <a href="/webbanhang/Category/add" class="btn btn-success">
        <i class="fas fa-plus mr-1"></i>Thêm danh mục mới
    </a>
</div>

<?php if (empty($categories)): ?>
    <div class="alert alert-info">Chưa có danh mục nào. <a href="/webbanhang/Category/add">Thêm ngay!</a></div>
<?php else: ?>
<div class="card shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th class="text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $i => $category): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?></strong>
                </td>
                <td class="text-muted">
                    <?php echo htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </td>
                <td class="text-center">
                    <a href="/webbanhang/Category/edit/<?php echo $category->id; ?>"
                       class="btn btn-sm btn-warning mr-1">
                        <i class="fas fa-edit mr-1"></i>Sửa
                    </a>
                    <a href="/webbanhang/Category/delete/<?php echo $category->id; ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Xóa danh mục này? Các sản phẩm thuộc danh mục cũng sẽ bị xóa!');">
                        <i class="fas fa-trash mr-1"></i>Xóa
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>

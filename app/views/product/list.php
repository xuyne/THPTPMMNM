<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-box mr-2"></i>Danh sách sản phẩm</h2>
    <a href="/webbanhang/Product/add" class="btn btn-success">
        <i class="fas fa-plus mr-1"></i>Thêm sản phẩm mới
    </a>
</div>

<?php if (empty($products)): ?>
    <div class="alert alert-info">Chưa có sản phẩm nào. <a href="/webbanhang/Product/add">Thêm ngay!</a></div>
<?php else: ?>
<div class="row">
    <?php foreach ($products as $product): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <?php if ($product->image): ?>
                <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                     class="card-img-top" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                     style="height: 200px; object-fit: cover;">
            <?php else: ?>
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                    <i class="fas fa-image fa-3x text-muted"></i>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title">
                    <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-dark">
                        <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </h5>
                <p class="card-text text-muted small">
                    <?php echo htmlspecialchars(mb_substr($product->description, 0, 80), ENT_QUOTES, 'UTF-8'); ?>...
                </p>
                <p class="text-danger font-weight-bold">
                    <?php echo number_format($product->price, 0, ',', '.'); ?> VNĐ
                </p>
                <span class="badge badge-info">
                    <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?>
                </span>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
                <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit mr-1"></i>Sửa
                </a>
                <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                    <i class="fas fa-trash mr-1"></i>Xóa
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>

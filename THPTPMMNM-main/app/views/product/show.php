<?php include 'app/views/shares/header.php'; ?>

<?php if ($product): ?>
<div class="card shadow-lg">
    <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Chi tiết sản phẩm</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-5 text-center">
                <?php if ($product->image): ?>
                    <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                         class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                         style="max-height: 350px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                         style="height: 300px;">
                        <i class="fas fa-image fa-5x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <h2 class="font-weight-bold text-dark">
                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                </h2>
                <hr>
                <p class="text-muted">
                    <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
                </p>
                <h3 class="text-danger font-weight-bold">
                    💰 <?php echo number_format($product->price, 0, ',', '.'); ?> VNĐ
                </h3>
                <p>
                    <strong>Danh mục:</strong>
                    <span class="badge badge-info px-3 py-2">
                        <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </p>
                <div class="mt-4">
                    <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning mr-2">
                        <i class="fas fa-edit mr-1"></i>Sửa sản phẩm
                    </a>
                    <a href="/webbanhang/Product" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
    <div class="alert alert-danger text-center">
        <h4><i class="fas fa-exclamation-triangle mr-2"></i>Không tìm thấy sản phẩm!</h4>
        <a href="/webbanhang/Product" class="btn btn-secondary mt-2">Quay lại danh sách</a>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>

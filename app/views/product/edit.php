<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0"><i class="fas fa-edit mr-2"></i>Sửa sản phẩm</h4>
    </div>
    <div class="card-body">

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/webbanhang/Product/update" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product->id; ?>">
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">

        <div class="form-group">
            <label for="name"><i class="fas fa-tag mr-1"></i>Tên sản phẩm <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="form-group">
            <label for="description"><i class="fas fa-align-left mr-1"></i>Mô tả <span class="text-danger">*</span></label>
            <textarea id="description" name="description" class="form-control" rows="4" required><?php
                echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8');
            ?></textarea>
        </div>
        <div class="form-group">
            <label for="price"><i class="fas fa-money-bill mr-1"></i>Giá (VNĐ) <span class="text-danger">*</span></label>
            <input type="number" id="price" name="price" class="form-control" step="1000" min="0"
                   value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="form-group">
            <label for="category_id"><i class="fas fa-folder mr-1"></i>Danh mục <span class="text-danger">*</span></label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category->id; ?>"
                        <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="image"><i class="fas fa-image mr-1"></i>Hình ảnh</label>
            <?php if ($product->image): ?>
                <div class="mb-2">
                    <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                         alt="Ảnh hiện tại" style="max-height: 150px; border-radius: 8px;">
                    <small class="d-block text-muted mt-1">Ảnh hiện tại. Tải lên ảnh mới để thay thế.</small>
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" class="form-control-file" accept="image/*">
            <small class="text-muted">Định dạng: JPG, PNG, GIF, WEBP. Tối đa 10MB.</small>
        </div>
        <div class="d-flex justify-content-between">
            <a href="/webbanhang/Product" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>Quay lại
            </a>
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save mr-1"></i>Lưu thay đổi
            </button>
        </div>
    </form>

    </div>
</div>
</div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

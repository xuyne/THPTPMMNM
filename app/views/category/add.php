<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="fas fa-folder-plus mr-2"></i>Thêm danh mục mới</h4>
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

    <form method="POST" action="/webbanhang/Category/save">
        <div class="form-group">
            <label for="name"><i class="fas fa-tag mr-1"></i>Tên danh mục <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="form-group">
            <label for="description"><i class="fas fa-align-left mr-1"></i>Mô tả</label>
            <textarea id="description" name="description" class="form-control" rows="3"><?php
                echo htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8');
            ?></textarea>
        </div>
        <div class="d-flex justify-content-between">
            <a href="/webbanhang/Category" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>Quay lại
            </a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save mr-1"></i>Thêm danh mục
            </button>
        </div>
    </form>

    </div>
</div>
</div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

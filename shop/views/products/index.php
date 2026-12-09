<h3 class="mb-3">Danh sách sản phẩm</h3>

<!-- Form lọc theo danh mục -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="index">

            <div class="col-md-4">
                <label for="category_id" class="form-label fw-semibold">Lọc theo danh mục</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">-- Tất cả danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>"
                            <?= $selectedCategory === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Lọc</button>
                <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng sản phẩm -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th class="text-end">Giá</th>
                    <th class="text-center">Số lượng</th>
                    <th class="text-center" style="width:110px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Không có sản phẩm nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int)$p['id'] ?></td>
                            <td class="fw-semibold"><?= e($p['name']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= e($p['category_name']) ?></span></td>
                            <td class="text-end"><?= number_format($p['price'], 0, ',', '.') ?> đ</td>
                            <td class="text-center"><?= (int)$p['quantity'] ?></td>
                            <td class="text-center">
                                <form method="post" action="index.php?action=delete" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="category_id" value="<?= (int)$selectedCategory ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

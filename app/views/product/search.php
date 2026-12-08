<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(base_url('')) ?>">Trang chủ</a></li><li class="breadcrumb-item active">Tìm kiếm sản phẩm</li></ol>
</nav>
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?php if ($filters['q'] !== ''): ?>Kết quả tìm kiếm cho “<?= e($filters['q']) ?>”<?php else: ?>Tất cả sản phẩm<?php endif; ?></h1>
        <p class="text-muted mb-0">Tìm thấy <strong><?= (int)$result['total'] ?></strong> sản phẩm phù hợp.</p>
    </div>
</div>
<div class="row g-4">
    <aside class="col-lg-3">
        <form method="GET" action="<?= e(base_url('product/search')) ?>" class="card card-body shadow-sm search-filter">
            <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
            <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
            <h2 class="h6">Danh mục</h2>
            <select name="category" class="form-select form-select-sm mb-3">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>" <?= (string)$filters['category'] === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <?php if ($brands): ?>
                <h2 class="h6">Thương hiệu</h2>
                <div class="search-brand-list mb-3">
                    <?php foreach ($brands as $brand): ?>
                        <label class="form-check small mb-1">
                            <input class="form-check-input" type="checkbox" name="brand[]" value="<?= e($brand) ?>" <?= in_array($brand, (array)$filters['brand'], true) ? 'checked' : '' ?>>
                            <span class="form-check-label"><?= e($brand) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h2 class="h6">Khoảng giá (đ)</h2>
            <div class="mb-2"><label class="form-label small" for="price_from">Giá từ</label><input id="price_from" type="number" min="0" step="1000" name="price_from" class="form-control form-control-sm" placeholder="Ví dụ: 100000" value="<?= e((string)$filters['price_from']) ?>"></div>
            <div class="mb-3"><label class="form-label small" for="price_to">Đến</label><input id="price_to" type="number" min="0" step="1000" name="price_to" class="form-control form-control-sm" placeholder="Ví dụ: 5000000" value="<?= e((string)$filters['price_to']) ?>"></div>
            <button type="submit" class="btn btn-primary btn-sm">Áp dụng lọc</button>
            <a href="<?= e(base_url('product/search')) ?>" class="btn btn-outline-secondary btn-sm mt-2">Xóa bộ lọc</a>
        </form>
    </aside>

    <section class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <span class="small text-muted">Hiển thị <?= count($result['items']) ?> / <?= (int)$result['total'] ?> sản phẩm</span>
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Sắp xếp: <?= e($sortLabels[$filters['sort']] ?? $sortLabels['newest']) ?></button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php foreach ($sortLabels as $key => $label): ?>
                        <li><a class="dropdown-item <?= $filters['sort'] === $key ? 'active' : '' ?>" href="<?= e(query_url(['sort' => $key, 'page' => 1])) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (empty($result['items'])): ?>
            <div class="alert alert-light border text-center py-5"><h2 class="h5">Không tìm thấy sản phẩm phù hợp</h2><p class="text-muted mb-3">Hãy thử từ khóa khác hoặc bỏ bớt điều kiện lọc.</p><a class="btn btn-outline-primary btn-sm" href="<?= e(base_url('product/search')) ?>">Xem tất cả sản phẩm</a></div>
        <?php else: ?>
            <div class="row row-cols-2 row-cols-md-3 g-3 g-lg-4 mb-4">
                <?php foreach ($result['items'] as $product): ?><?= product_card_html($product) ?><?php endforeach; ?>
            </div>
            <?= pagination_html((int)$result['page'], (int)$result['totalPages']) ?>
        <?php endif; ?>

        <?php if (isset($_GET['debug'])): ?>
            <p class="text-muted small mt-3">[Debug] Số truy vấn trong phần tìm kiếm/lọc: <strong><?= (int)Database::$queryCount ?></strong> (2 truy vấn chính: đếm tổng + lấy danh sách kèm ảnh; có thể có thêm truy vấn lấy thương hiệu).</p>
        <?php endif; ?>
    </section>
</div>

<nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(base_url('')) ?>">Trang chủ</a></li><?php if($category): ?><li class="breadcrumb-item"><a href="<?= e(base_url('category/show/'.$category['slug'])) ?>"><?= e($category['name']) ?></a></li><?php endif; ?><li class="breadcrumb-item active"><?= e($product['name']) ?></li></ol></nav>
<div class="row g-4"><div class="col-md-6"><?php $mainImage=$images[0]['file_name'] ?? null; ?><img id="mainImage" src="<?= e(product_image_url($mainImage,'full')) ?>" alt="<?= e($images[0]['alt_text'] ?? $product['name']) ?>" class="img-fluid rounded border mb-3 product-main-image"><?php if(count($images)>1): ?><div class="d-flex gap-2 flex-wrap"><?php foreach($images as $img): ?><img src="<?= e(product_image_url($img['file_name'],'thumb')) ?>" alt="<?= e($img['alt_text'] ?? $product['name']) ?>" class="border rounded thumb-select <?= $img['is_primary']?'border-primary border-2':'' ?>" data-full="<?= e(product_image_url($img['file_name'],'full')) ?>" data-alt="<?= e($img['alt_text'] ?? $product['name']) ?>"><?php endforeach; ?></div><?php endif; ?></div><div class="col-md-6"><h1 class="h3"><?= e($product['name']) ?></h1><p class="text-muted">Thương hiệu: <?= e($product['brand'] ?: 'Đang cập nhật') ?> · Mã SP: <?= e($product['sku']) ?></p><?php if((int)$product['stock']>0): ?><span class="badge bg-success mb-3">Còn hàng</span><?php else: ?><span class="badge bg-danger mb-3">Hết hàng</span><?php endif; ?><p class="fs-3 fw-bold text-danger"><?= format_vnd($product['price']) ?></p><p style="white-space:pre-line"><?= e($product['description']) ?></p><p class="text-muted">Tồn kho: <?= (int)$product['stock'] ?> sản phẩm</p><?php if ((int)$product['stock'] > 0): ?>
<form id="addToCartForm" class="d-flex align-items-center gap-2 mt-4" data-product-id="<?= (int)$product['id'] ?>">
    <?= csrf_field() ?>
    <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>"
           class="form-control" style="width:90px" aria-label="Số lượng">
    <button type="submit" class="btn btn-primary">Thêm vào giỏ hàng</button>
</form>
<?php else: ?>
    <button type="button" class="btn btn-secondary mt-3" disabled>Đã hết hàng</button>
<?php endif; ?>
<div id="addToCartMsg" class="small mt-2" role="status" aria-live="polite"></div></div></div>
<?php if(!empty($related)): ?><hr class="my-5"><h2 class="h5 mb-3">Sản phẩm liên quan</h2><div class="row row-cols-2 row-cols-md-4 g-4"><?php foreach($related as $r): ?><?= product_card_html($r) ?><?php endforeach; ?></div><?php endif; ?>
<script>document.querySelectorAll('.thumb-select').forEach(function(thumb){thumb.addEventListener('click',function(){document.getElementById('mainImage').src=this.dataset.full;document.getElementById('mainImage').alt=this.dataset.alt;document.querySelectorAll('.thumb-select').forEach(function(t){t.classList.remove('border-primary','border-2')});this.classList.add('border-primary','border-2')})});
var addCartForm = document.getElementById('addToCartForm');
if (addCartForm) {
    addCartForm.addEventListener('submit', function (event) {
        event.preventDefault();
        var button = addCartForm.querySelector('button[type="submit"]');
        var message = document.getElementById('addToCartMsg');
        button.disabled = true;
        var formData = new FormData(addCartForm);
        formData.append('product_id', addCartForm.dataset.productId);
        fetch('<?= e(base_url('cart/add')) ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(function (response) {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then(function (data) {
            message.textContent = data.message;
            message.className = 'small mt-2 ' + (data.success ? 'text-success' : 'text-danger');
            if (data.success) {
                var badge = document.getElementById('cartBadge');
                if (badge) badge.textContent = data.cart_count;
            }
        })
        .catch(function () {
            message.textContent = 'Không thể thêm sản phẩm. Vui lòng tải lại trang và thử lại.';
            message.className = 'small mt-2 text-danger';
        })
        .finally(function () { button.disabled = false; });
    });
}
</script>

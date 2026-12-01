<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0">Giỏ hàng của bạn</h1>
    <a class="btn btn-outline-primary btn-sm" href="<?= e(base_url('')) ?>">Tiếp tục mua sắm</a>
</div>

<?php if (empty($cart['lines'])): ?>
    <div class="alert alert-light border text-center py-5"><div class="display-5 mb-3">🛒</div><h2 class="h5">Giỏ hàng đang trống</h2><p class="text-muted">Hãy chọn sản phẩm bạn muốn mua.</p><a class="btn btn-primary" href="<?= e(base_url('')) ?>">Khám phá sản phẩm</a></div>
<?php else: ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="table-responsive"><table class="table align-middle bg-white">
            <thead class="table-light"><tr><th>Sản phẩm</th><th>Đơn giá</th><th style="min-width:175px">Số lượng</th><th>Thành tiền</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cart['lines'] as $line): ?>
                <tr>
                    <td><div class="d-flex align-items-center gap-3"><img src="<?= e(product_image_url($line['image'], 'thumb')) ?>" alt="<?= e($line['name']) ?>" class="rounded border" style="width:68px;height:68px;object-fit:cover"><a class="text-decoration-none text-dark fw-semibold" href="<?= e(base_url('product/detail/' . (int)$line['product_id'])) ?>"><?= e($line['name']) ?></a></div></td>
                    <td><?= format_vnd($line['price']) ?></td>
                    <td><form method="POST" action="<?= e(base_url('cart/update')) ?>" class="d-flex gap-2"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$line['product_id'] ?>"><input type="number" name="quantity" value="<?= (int)$line['quantity'] ?>" min="1" max="<?= (int)$line['stock'] ?>" class="form-control form-control-sm" style="width:76px"><button class="btn btn-sm btn-outline-primary" type="submit">Cập nhật</button></form><small class="text-muted">Còn <?= (int)$line['stock'] ?> sản phẩm</small></td>
                    <td class="text-danger fw-bold"><?= format_vnd($line['line_total']) ?></td>
                    <td><form method="POST" action="<?= e(base_url('cart/remove')) ?>" onsubmit="return confirm('Bạn muốn xóa sản phẩm này khỏi giỏ?')"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$line['product_id'] ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <form method="POST" action="<?= e(base_url('cart/clear')) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')"><?= csrf_field() ?><button type="submit" class="btn btn-outline-secondary btn-sm">Xóa toàn bộ giỏ hàng</button></form>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h5 mb-3">Mã giảm giá</h2>
            <div class="input-group mb-2"><input type="text" id="couponCode" class="form-control text-uppercase" placeholder="Nhập mã giảm giá" value="<?= e($couponCode) ?>"><button type="button" id="applyCouponBtn" class="btn btn-outline-primary">Áp dụng</button></div>
            <div id="couponMsg" class="small mb-3" aria-live="polite"><?php if (!empty($pricing['coupon'])): ?><span class="text-success">Đã áp dụng mã <?= e($pricing['coupon']['code']) ?>.</span><?php elseif (!empty($pricing['errors'])): ?><span class="text-danger"><?= e(implode(' ', $pricing['errors'])) ?></span><?php endif; ?></div>

            <h2 class="h6 mb-2">Phương thức vận chuyển</h2>
            <div class="form-check"><input class="form-check-input shipping-option" type="radio" name="shipping_method" id="shipStandard" value="standard" <?= $shippingMethod === 'standard' ? 'checked' : '' ?>><label class="form-check-label" for="shipStandard">Giao tiêu chuẩn (30.000 đ)</label></div>
            <div class="form-check mb-3"><input class="form-check-input shipping-option" type="radio" name="shipping_method" id="shipExpress" value="express" <?= $shippingMethod === 'express' ? 'checked' : '' ?>><label class="form-check-label" for="shipExpress">Giao nhanh (50.000 đ)</label></div>
            <?php if ($pricing['subtotal'] < PricingService::FREE_SHIP_THRESHOLD): ?><div class="alert alert-info py-2 small">Mua thêm <strong><?= format_vnd(PricingService::FREE_SHIP_THRESHOLD - $pricing['subtotal']) ?></strong> để được miễn phí vận chuyển.</div><?php else: ?><div class="alert alert-success py-2 small">Đơn hàng được miễn phí vận chuyển.</div><?php endif; ?>
            <hr>
            <div class="d-flex justify-content-between small mb-2"><span>Tiền hàng</span><span id="sumSubtotal"><?= format_vnd($pricing['subtotal']) ?></span></div>
            <div class="d-flex justify-content-between small mb-2"><span>Giảm giá</span><span id="sumDiscount" class="text-success">-<?= format_vnd($pricing['discount']) ?></span></div>
            <div class="d-flex justify-content-between small mb-2"><span>Phí vận chuyển</span><span id="sumShipping"><?= $pricing['shipping_fee'] > 0 ? format_vnd($pricing['shipping_fee']) : 'Miễn phí' ?></span></div>
            <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-3"><span>Tổng thanh toán</span><span id="sumTotal" class="text-danger"><?= format_vnd($pricing['total']) ?></span></div>
            <button class="btn btn-primary w-100 mt-3" disabled title="Chức năng đặt hàng sẽ được hoàn thiện ở Buổi 8">Tiến hành đặt hàng (Buổi 8)</button>
        </div></div>
    </div>
</div>
<script>
(function () {
    var applyBtn = document.getElementById('applyCouponBtn');
    var codeInput = document.getElementById('couponCode');
    var msg = document.getElementById('couponMsg');
    if (!applyBtn || !codeInput || !msg) return;

    function recalc() {
        var selectedShipping = document.querySelector('input[name="shipping_method"]:checked');
        var formData = new FormData();
        formData.append('csrf_token', <?= json_encode(csrf_token()) ?>);
        formData.append('coupon_code', codeInput.value);
        formData.append('shipping_method', selectedShipping ? selectedShipping.value : 'standard');
        applyBtn.disabled = true;
        applyBtn.textContent = 'Đang tính...';

        fetch(<?= json_encode(base_url('cart/applyCoupon')) ?>, {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: formData
        }).then(function (response) {
            if (!response.ok) throw new Error('Không thể cập nhật tổng tiền. Vui lòng tải lại trang.');
            return response.json();
        }).then(function (data) {
            document.getElementById('sumSubtotal').textContent = data.subtotal_fmt;
            document.getElementById('sumDiscount').textContent = '- ' + data.discount_fmt;
            document.getElementById('sumShipping').textContent = data.shipping_fee > 0 ? data.shipping_fee_fmt : 'Miễn phí';
            document.getElementById('sumTotal').textContent = data.total_fmt;
            msg.textContent = '';
            msg.className = 'small mb-3';
            if (data.success && codeInput.value.trim() !== '') {
                msg.textContent = 'Đã áp dụng mã ' + codeInput.value.trim().toUpperCase() + '.';
                msg.classList.add('text-success');
            } else if (!data.success) {
                msg.textContent = (data.errors || ['Mã giảm giá không hợp lệ.']).join(' ');
                msg.classList.add('text-danger');
            }
        }).catch(function (error) {
            msg.textContent = error.message;
            msg.className = 'small mb-3 text-danger';
        }).finally(function () {
            applyBtn.disabled = false;
            applyBtn.textContent = 'Áp dụng';
        });
    }
    applyBtn.addEventListener('click', recalc);
    document.querySelectorAll('.shipping-option').forEach(function (radio) {
        radio.addEventListener('change', recalc);
    });
})();
</script>
<?php endif; ?>

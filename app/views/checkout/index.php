<h1 class="h4 mb-4">Thông tin thanh toán</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <form method="POST" action="<?= e(base_url('checkout/placeOrder')) ?>" class="card card-body shadow-sm">
            <?= csrf_field() ?>
            <h2 class="h6 mb-3">Thông tin người nhận</h2>
            <div class="mb-3"><label class="form-label">Họ tên người nhận</label><input class="form-control" name="receiver_name" maxlength="150" required value="<?= e($user['full_name']??'') ?>"></div>
            <div class="mb-3"><label class="form-label">Số điện thoại</label><input class="form-control" name="phone" maxlength="20" required value="<?= e($user['phone']??'') ?>"></div>
            <div class="mb-3"><label class="form-label">Địa chỉ nhận hàng</label><textarea class="form-control" name="address" rows="3" maxlength="255" required><?= e($user['address']??'') ?></textarea></div>
            <h2 class="h6 mb-2">Phương thức vận chuyển</h2>
            <div class="form-check"><input class="form-check-input" type="radio" name="shipping_method" id="standard" value="standard" <?= $shippingMethod==='standard'?'checked':'' ?>><label class="form-check-label" for="standard">Giao tiêu chuẩn (30.000đ)</label></div>
            <div class="form-check mb-3"><input class="form-check-input" type="radio" name="shipping_method" id="express" value="express" <?= $shippingMethod==='express'?'checked':'' ?>><label class="form-check-label" for="express">Giao nhanh (50.000đ)</label></div>
            <h2 class="h6 mb-2">Thanh toán</h2><p class="small text-muted">Thanh toán khi nhận hàng (COD).</p>
            <?php if (!empty($pricing['errors'])): ?><div class="alert alert-warning"><?= e(implode(' ',$pricing['errors'])) ?></div><?php endif; ?>
            <button class="btn btn-primary" type="submit">Xác nhận đặt hàng</button>
            <a class="btn btn-link mt-2" href="<?= e(base_url('cart/index')) ?>">Quay lại giỏ hàng</a>
        </form>
    </div>
    <div class="col-lg-5"><div class="card shadow-sm"><div class="card-body"><h2 class="h6 mb-3">Đơn hàng của bạn</h2>
        <?php foreach($cart['lines'] as $line): ?><div class="d-flex align-items-center gap-2 mb-2"><img src="<?= e(product_image_url($line['image'],'thumb')) ?>" alt="" class="rounded border" style="width:48px;height:48px;object-fit:cover"><div class="small flex-grow-1"><?= e($line['name']) ?> × <?= (int)$line['quantity'] ?></div><span class="small text-nowrap"><?= format_vnd($line['line_total']) ?></span></div><?php endforeach; ?>
        <hr><div class="d-flex justify-content-between small mb-2"><span>Tiền hàng</span><span><?= format_vnd($pricing['subtotal']) ?></span></div><div class="d-flex justify-content-between small mb-2"><span>Giảm giá</span><span class="text-success">-<?= format_vnd($pricing['discount']) ?></span></div><div class="d-flex justify-content-between small mb-2"><span>Vận chuyển</span><span><?= $pricing['shipping_fee']>0?format_vnd($pricing['shipping_fee']):'Miễn phí' ?></span></div><div class="d-flex justify-content-between fw-bold fs-5 border-top pt-3"><span>Tổng cộng</span><span class="text-danger"><?= format_vnd($pricing['total']) ?></span></div>
    </div></div></div>
</div>

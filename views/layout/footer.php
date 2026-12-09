    </div>
</main>

<footer class="bg-dark text-light py-4 mt-auto">
    <div class="container">
        <div class="row gy-3">
            <div class="col-md-5">
                <h5 class="fw-bold"><i class="bi bi-droplet-half"></i> Perfume Shop</h5>
                <p class="text-secondary mb-0 small">
                    Cửa hàng nước hoa chính hãng, mang đến hương thơm đẳng cấp cho bạn mỗi ngày.
                </p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">Liên kết</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a class="link-light text-decoration-none" href="<?= e(BASE_URL) ?>?act=/">Trang chủ</a></li>
                    <li><a class="link-light text-decoration-none" href="<?= e(BASE_URL) ?>?act=san-pham">Sản phẩm</a></li>
                    <li><a class="link-light text-decoration-none" href="<?= e(BASE_URL) ?>?act=don-hang">Đơn hàng</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold">Liên hệ</h6>
                <ul class="list-unstyled small mb-0 text-secondary">
                    <li><i class="bi bi-telephone"></i> 1900 0000</li>
                    <li><i class="bi bi-envelope"></i> contact@nh.com</li>
                    <li><i class="bi bi-geo-alt"></i> Hồ Chí Minh, Việt Nam</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-secondary small mb-0">
            &copy; <?= date('Y') ?> Perfume Shop. Thanh toán khi nhận hàng (COD).
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(BASE_URL) ?>assets/js/app.js"></script>
</body>
</html>

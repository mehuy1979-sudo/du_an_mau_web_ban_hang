    </div>
</main>

<footer class="site-footer mt-auto">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-5">
                <span class="footer-mark">Perfume Shop</span>
                <p class="mb-3" style="max-width: 32rem;">
                    Nước hoa chính hãng, chọn lọc từ những nhà nước hoa lâu đời.
                    Giao toàn quốc, khách nhận hàng rồi mới thanh toán.
                </p>
                <p class="mb-0" style="font-size: .8rem; letter-spacing: 0; color: var(--amber);">
                    Thanh toán khi nhận hàng (COD), giao toàn quốc
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Khám phá</h6>
                <ul class="footer-list">
                    <li><a href="<?= e(BASE_URL) ?>?act=/">Trang chủ</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=san-pham">Bộ sưu tập</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=san-pham&category=1">Nước hoa nam</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=san-pham&category=2">Nước hoa nữ</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=san-pham&category=3">Unisex</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=bai-viet">Bài viết</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Tài khoản</h6>
                <ul class="footer-list">
                    <li><a href="<?= e(BASE_URL) ?>?act=dang-nhap">Đăng nhập</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=dang-ky">Đăng ký</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=don-hang">Đơn hàng</a></li>
                    <li><a href="<?= e(BASE_URL) ?>?act=thong-tin">Thông tin cá nhân</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6>Liên hệ</h6>
                <ul class="footer-list">
                    <li><a href="tel:19000000">1900 0000</a></li>
                    <li><a href="mailto:contact@nh.com">contact@nh.com</a></li>
                    <li>Hà Nội, Việt Nam</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> Perfume Shop</span>
            <span>Hotline 1900 0000, 8:00 – 21:00 hằng ngày</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(BASE_URL) ?>assets/js/app.js?v=<?= (int) @filemtime(PATH_ROOT . 'assets/js/app.js') ?>"></script>
</body>
</html>

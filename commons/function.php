<?php

// Kết nối CSDL qua PDO
function connectDB() {
    // Kết nối CSDL
    $host = DB_HOST;
    $port = DB_PORT;
    $dbname = DB_NAME;

    try {
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", DB_USERNAME, DB_PASSWORD);

        // cài đặt chế độ báo lỗi là xử lý ngoại lệ
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // cài đặt chế độ trả dữ liệu
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
        return $conn;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

function uploadFile($file, $folderSave){
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allow = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($extension, $allow)) {
        return null;
    }

    $fileName = uniqid() . '.' . $extension;
    $pathStorage = $folderSave . $fileName;
    $pathSave = PATH_ROOT . $pathStorage; // Đường dẫn tuyệt đối của file

    if (move_uploaded_file($file['tmp_name'], $pathSave)) {
        return $pathStorage;
    }
    return null;
}

function deleteFile($file){
    if (empty($file)) {
        return;
    }
    $pathDelete = PATH_ROOT . $file;
    if (file_exists($pathDelete)) {
        unlink($pathDelete); // Hàm unlink dùng để xóa file
    }
}

// ===================== SESSION / AUTH =====================

function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Người dùng đã đăng nhập chưa
function isLoggedIn(): bool
{
    startSession();
    return isset($_SESSION['user']);
}

function currentUser(): ?array
{
    startSession();
    return $_SESSION['user'] ?? null;
}

// Bắt buộc đăng nhập mới được truy cập
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('danger', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('?act=dang-nhap');
    }
}

// Bắt buộc quyền admin
function requireAdmin(): void
{
    startSession();
    if (!isset($_SESSION['admin'])) {
        setFlash('danger', 'Vui lòng đăng nhập bằng tài khoản quản trị.');
        redirect('?act=admin-login');
    }
}

// ID của quản trị viên đang đăng nhập
function currentAdminId(): int
{
    startSession();
    return (int) ($_SESSION['admin']['id'] ?? 0);
}

// ===================== FLASH MESSAGE =====================

function setFlash(string $type, string $message): void
{
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    startSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Hiển thị thông báo dạng toast popup (góc trên bên phải).
 * Tham số $flash tùy chọn: ['type' => ..., 'message' => ...].
 */
function renderFlash(?array $flash = null): void
{
    if ($flash === null) {
        $flash = getFlash();
    }
    if (!$flash || empty($flash['message'])) {
        return;
    }

    $type = in_array($flash['type'] ?? 'info', ['success', 'danger', 'warning', 'info'], true)
        ? $flash['type']
        : 'info';

    // Icon vẽ bằng CSS (assets/css/style.css) nên không phụ thuộc font Bootstrap
    // Icons từ CDN — nếu CDN không tải được thì toast vẫn hiện đầy đủ.
    echo '<div class="app-toast-container">'
        . '<div class="app-toast toast-type-' . $type . '" role="alert" aria-live="assertive" aria-atomic="true"'
        . ' data-bs-delay="10000" data-bs-autohide="true">'
        . '<div class="toast-body">'
        . '<span class="toast-icon toast-icon-' . $type . '" aria-hidden="true"></span>'
        . '<div class="flex-grow-1">' . e($flash['message']) . '</div>'
        . '</div>'
        . '<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Đóng"></button>'
        . '<div class="toast-progress toast-progress-' . $type . '"></div>'
        . '</div>'
        . '</div>';
}

/**
 * Gom các lỗi validate thành 1 thông báo toast.
 */
function renderErrorToast(array $errors): void
{
    if (!$errors) {
        return;
    }
    renderFlash([
        'type'    => 'danger',
        'message' => implode(' ', $errors),
    ]);
}

// ===================== CSRF =====================

function csrfToken(): string
{
    startSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf(): void
{
    startSession();
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        // Không die() trần trụi nữa: đặt thông báo rồi quay lại trang trước
        // để người dùng thấy toast lỗi và biết cần tải lại form.
        setFlash('danger', 'Phiên làm việc đã hết hạn, vui lòng tải lại trang và thử lại.');
        redirect(csrfBackUrl());
    }
}

/**
 * URL quay lại sau khi CSRF thất bại: ưu tiên trang gửi form (referer cùng host),
 * nếu không có thì về trang chủ.
 */
function csrfBackUrl(): string
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    if ($referer !== '') {
        $refHost  = parse_url($referer, PHP_URL_HOST);
        $selfHost = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '');
        if ($refHost && $refHost === $selfHost) {
            $path  = parse_url($referer, PHP_URL_PATH);
            $query = parse_url($referer, PHP_URL_QUERY);
            // Chỉ nhận đường dẫn nội bộ, tránh protocol-relative "//host" (open redirect)
            if ($path && $path[0] === '/' && !str_starts_with($path, '//')) {
                return $path . ($query ? '?' . $query : '');
            }
        }
    }
    return '?act=/';
}

// ===================== HELPERS =====================

// Escape output chống XSS
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Điều hướng
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// Tạo URL nội bộ kèm BASE_URL
function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

// Định dạng giá tiền VNĐ
function formatPrice($price): string
{
    return number_format((float) $price, 0, ',', '.') . ' đ';
}

// Tổng số lượng sản phẩm trong giỏ (0 nếu chưa đăng nhập)
function cartCount(): int
{
    if (!isLoggedIn() || !class_exists('CartModel')) {
        return 0;
    }
    $cart = new CartModel();
    return $cart->count((int) currentUser()['id']);
}

// Màu dung dịch + nền theo nhóm hương (dùng chung cho mọi nơi có flacon)
function categoryTone(int $categoryId): array
{
    $map = [
        1 => ['liquid' => '#e0a94a', 'bg' => '#fdf3de'],
        2 => ['liquid' => '#e8827a', 'bg' => '#fdece8'],
        3 => ['liquid' => '#3f9c7c', 'bg' => '#e6f3ec'],
    ];
    return $map[$categoryId] ?? ['liquid' => '#9aa79f', 'bg' => '#f1f4f2'];
}

// Nhãn + class cho trạng thái đơn hàng
function orderStatus(string $status): array
{
    return match ($status) {
        'pending'   => ['Chờ xử lý', 'is-pending'],
        'confirmed' => ['Đã xác nhận', 'is-confirmed'],
        'shipping'  => ['Đang giao', 'is-shipping'],
        'completed' => ['Hoàn tất', 'is-completed'],
        'cancelled' => ['Đã hủy', 'is-cancelled'],
        default     => [$status, ''],
    };
}

// Lấy tham số GET dạng số nguyên
function getInt(string $key, int $default = 0): int
{
    return isset($_GET[$key]) ? (int) $_GET[$key] : $default;
}

// Lấy tham số GET đã trim
function getString(string $key, string $default = ''): string
{
    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}

// Lấy tham số POST đã trim
function postString(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

// Phân trang: trả về cấu trúc thông tin phân trang
function paginate(int $total, int $perPage, int $currentPage): array
{
    $perPage = max(1, $perPage);
    $totalPages = max(1, (int) ceil($total / $perPage));
    $currentPage = min(max(1, $currentPage), $totalPages);

    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => ($currentPage - 1) * $perPage,
    ];
}

// Render thanh phân trang Bootstrap, giữ nguyên các query hiện tại
function renderPagination(array $pagination, string $act): void
{
    if ($pagination['total_pages'] <= 1) {
        return;
    }

    $query = $_GET;
    $query['act'] = $act;

    $link = function (int $page) use ($query) {
        $query['page'] = $page;
        return '?' . http_build_query($query);
    };

    echo '<nav><ul class="pagination justify-content-center">';

    $current = $pagination['current_page'];
    $total = $pagination['total_pages'];

    echo '<li class="page-item ' . ($current <= 1 ? 'disabled' : '') . '">'
        . '<a class="page-link" href="' . e($link(max(1, $current - 1))) . '">&laquo;</a></li>';

    for ($i = max(1, $current - 2); $i <= min($total, $current + 2); $i++) {
        echo '<li class="page-item ' . ($i === $current ? 'active' : '') . '">'
            . '<a class="page-link" href="' . e($link($i)) . '">' . $i . '</a></li>';
    }

    echo '<li class="page-item ' . ($current >= $total ? 'disabled' : '') . '">'
        . '<a class="page-link" href="' . e($link(min($total, $current + 1))) . '">&raquo;</a></li>';

    echo '</ul></nav>';
}

// ===================== BÀI VIẾT / MÃ GIẢM GIÁ =====================

// Chuyển tiêu đề tiếng Việt thành slug URL: "Nước hoa mùa hè" -> "nuoc-hoa-mua-he"
function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');

    $map = [
        'a' => ['á', 'à', 'ả', 'ã', 'ạ', 'ă', 'ắ', 'ằ', 'ẳ', 'ẵ', 'ặ', 'â', 'ấ', 'ầ', 'ẩ', 'ẫ', 'ậ'],
        'e' => ['é', 'è', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ế', 'ề', 'ể', 'ễ', 'ệ'],
        'i' => ['í', 'ì', 'ỉ', 'ĩ', 'ị'],
        'o' => ['ó', 'ò', 'ỏ', 'õ', 'ọ', 'ô', 'ố', 'ồ', 'ổ', 'ỗ', 'ộ', 'ơ', 'ớ', 'ờ', 'ở', 'ỡ', 'ợ'],
        'u' => ['ú', 'ù', 'ủ', 'ũ', 'ụ', 'ư', 'ứ', 'ừ', 'ử', 'ữ', 'ự'],
        'y' => ['ý', 'ỳ', 'ỷ', 'ỹ', 'ỵ'],
        'd' => ['đ'],
    ];
    $search  = [];
    $replace = [];
    foreach ($map as $ascii => $chars) {
        foreach ($chars as $char) {
            $search[]  = $char;
            $replace[] = $ascii;
        }
    }
    $text = str_replace($search, $replace, $text);

    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

// Mô tả ngắn gọn một mã giảm giá để hiển thị ở trang quản trị / thanh toán
function couponLabel(array $coupon): string
{
    if (($coupon['type'] ?? '') === 'fixed') {
        return 'Giảm ' . formatPrice($coupon['value']);
    }
    $label = 'Giảm ' . rtrim(rtrim(number_format((float) $coupon['value'], 2, ',', '.'), '0'), ',') . '%';
    if (!empty($coupon['max_discount'])) {
        $label .= ' (tối đa ' . formatPrice($coupon['max_discount']) . ')';
    }
    return $label;
}

// Render nội dung bài viết đơn giản: "## " -> h2, "- " -> ul/li, còn lại -> p
function renderArticleContent(string $content): string
{
    $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
    $html = '';
    $inList = false;

    foreach ($lines as $line) {
        $line = rtrim($line);
        if (trim($line) === '') {
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
            continue;
        }

        if (str_starts_with($line, '## ')) {
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
            $html .= '<h2>' . e(substr($line, 3)) . '</h2>';
        } elseif (str_starts_with($line, '- ')) {
            if (!$inList) {
                $html .= '<ul>';
                $inList = true;
            }
            $html .= '<li>' . e(substr($line, 2)) . '</li>';
        } else {
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
            $html .= '<p>' . e($line) . '</p>';
        }
    }

    if ($inList) {
        $html .= '</ul>';
    }
    return $html;
}

/**
 * In ảnh sản phẩm nếu có file thật, ngược lại in chai nước hoa placeholder.
 */
function productThumbInner(array $item): string
{
    $img = $item['image'] ?? '';
    if ($img !== '' && file_exists(PATH_ROOT . $img)) {
        return '<img src="' . e(BASE_URL . $img) . '" alt="' . e($item['name'] ?? '') . '" loading="lazy">';
    }
    return '<span class="product-placeholder"><span class="flacon"><span class="flacon-cap"></span>'
        . '<span class="flacon-neck"></span><span class="flacon-body"></span></span></span>';
}

<?php
// Quản trị bài viết: danh sách, thêm, sửa, ẩn/hiện, xóa
class AdminArticleController
{
    public $modelArticle;
    public $errors = [];

    public function __construct()
    {
        $this->modelArticle = new ArticleModel();
    }

    public function index()
    {
        requireAdmin();

        $title   = 'Bài viết';
        $perPage = 10;
        $keyword = getString('keyword');
        $status  = getString('status');
        if ($status !== '0' && $status !== '1') {
            $status = '';
        }

        $total      = $this->modelArticle->countAdmin($keyword, $status);
        $pagination = paginate($total, $perPage, getInt('page', 1));
        $articles   = $this->modelArticle->getAdminPaginated(
            $pagination['per_page'],
            $pagination['offset'],
            $keyword,
            $status
        );
        $filters = ['keyword' => $keyword, 'status' => $status];

        require_once './views/admin/articles/index.php';
    }

    public function create()
    {
        requireAdmin();

        $title = 'Thêm bài viết';
        $article = [
            'id' => 0, 'title' => '', 'slug' => '', 'excerpt' => '',
            'content' => '', 'image' => null, 'status' => 1,
        ];
        $errors = $this->errors;
        $action = '?act=admin-bai-viet-luu';

        require_once './views/admin/articles/form.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-bai-viet');
        }
        requireAdmin();
        verifyCsrf();

        $data = $this->collectInput();
        $data['slug'] = $data['slug'] === ''
            ? $this->uniqueSlug($data['title'])
            : slugify($data['slug']);
        if ($data['slug'] === '') {
            $data['slug'] = $this->uniqueSlug($data['title']);
        }
        $this->validate($data, 0);

        $image = $this->resolveImage(null);

        if ($this->errors) {
            $title = 'Thêm bài viết';
            $article = array_merge($data, ['id' => 0, 'image' => $image]);
            $errors = $this->errors;
            $action = '?act=admin-bai-viet-luu';
            require_once './views/admin/articles/form.php';
            return;
        }

        $data['image'] = $image;
        $id = $this->modelArticle->create($data);
        setFlash('success', 'Đã thêm bài viết "' . $data['title'] . '".');
        redirect('?act=admin-bai-viet-sua&id=' . $id);
    }

    public function edit()
    {
        requireAdmin();

        $id = getInt('id', 0);
        $article = $this->modelArticle->find($id);

        if (!$article) {
            setFlash('danger', 'Bài viết không tồn tại.');
            redirect('?act=admin-bai-viet');
        }

        $title = 'Sửa bài viết';
        $errors = $this->errors;
        $action = '?act=admin-bai-viet-cap-nhat&id=' . $id;

        require_once './views/admin/articles/form.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-bai-viet');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $article = $this->modelArticle->find($id);

        if (!$article) {
            setFlash('danger', 'Bài viết không tồn tại.');
            redirect('?act=admin-bai-viet');
        }

        $data = $this->collectInput();
        $data['slug'] = $data['slug'] === ''
            ? $this->uniqueSlug($data['title'], $id)
            : slugify($data['slug']);
        if ($data['slug'] === '') {
            $data['slug'] = $this->uniqueSlug($data['title'], $id);
        }
        $this->validate($data, $id);

        $image = $this->resolveImage($article['image'] ?? null);

        if ($this->errors) {
            $title = 'Sửa bài viết';
            $article = array_merge($data, ['id' => $id, 'image' => $image]);
            $errors = $this->errors;
            $action = '?act=admin-bai-viet-cap-nhat&id=' . $id;
            require_once './views/admin/articles/form.php';
            return;
        }

        if ($image !== ($article['image'] ?? null)) {
            $this->removeUploadedImage($article['image'] ?? null);
        }

        $data['image'] = $image;
        $this->modelArticle->update($id, $data);
        setFlash('success', 'Đã cập nhật bài viết "' . $data['title'] . '".');
        redirect('?act=admin-bai-viet-sua&id=' . $id);
    }

    public function toggleStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-bai-viet');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $article = $this->modelArticle->find($id);

        if (!$article) {
            setFlash('danger', 'Bài viết không tồn tại.');
            redirect('?act=admin-bai-viet');
        }

        $newStatus = (int) $article['status'] === 1 ? 0 : 1;
        $this->modelArticle->setStatus($id, $newStatus);
        setFlash('success', $newStatus === 1 ? 'Đã xuất bản bài viết.' : 'Đã ẩn bài viết khỏi trang công khai.');
        redirect('?act=admin-bai-viet');
    }

    public function destroy()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-bai-viet');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $article = $this->modelArticle->find($id);

        if (!$article) {
            setFlash('danger', 'Bài viết không tồn tại.');
            redirect('?act=admin-bai-viet');
        }

        $this->removeUploadedImage($article['image'] ?? null);
        $this->modelArticle->delete($id);
        setFlash('success', 'Đã xóa bài viết "' . $article['title'] . '".');
        redirect('?act=admin-bai-viet');
    }

    // ===================== helpers =====================

    private function collectInput(): array
    {
        return [
            'title'   => postString('title'),
            'slug'    => postString('slug'),
            'excerpt' => postString('excerpt'),
            'content' => postString('content'),
            'status'  => postString('status', '1') === '0' ? 0 : 1,
        ];
    }

    private function validate(array $data, int $exceptId): void
    {
        if ($data['title'] === '') {
            $this->errors[] = 'Vui lòng nhập tiêu đề bài viết.';
        } elseif (mb_strlen($data['title']) > 200) {
            $this->errors[] = 'Tiêu đề tối đa 200 ký tự.';
        }

        if ($data['slug'] === '') {
            $this->errors[] = 'Không tạo được đường dẫn cho bài viết.';
        } elseif (mb_strlen($data['slug']) > 220) {
            $this->errors[] = 'Đường dẫn tối đa 220 ký tự.';
        } elseif ($this->modelArticle->slugExists($data['slug'], $exceptId)) {
            $this->errors[] = 'Đường dẫn "' . $data['slug'] . '" đã được dùng cho bài khác.';
        }

        if (mb_strlen($data['excerpt']) > 300) {
            $this->errors[] = 'Mô tả ngắn tối đa 300 ký tự.';
        }

        if ($data['content'] === '') {
            $this->errors[] = 'Vui lòng nhập nội dung bài viết.';
        }
    }

    // Tạo slug duy nhất, tự thêm -2, -3... nếu trùng
    private function uniqueSlug(string $base, int $exceptId = 0): string
    {
        $base = slugify($base);
        if ($base === '') {
            $base = 'bai-viet';
        }

        $slug = $base;
        $i = 2;
        while ($this->modelArticle->slugExists($slug, $exceptId) && $i <= 50) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    private function resolveImage(?string $current): ?string
    {
        if (!empty($_FILES['image']['name'])) {
            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $this->errors[] = 'Tải ảnh thất bại, vui lòng thử lại.';
                return $current;
            }

            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $this->errors[] = 'Ảnh chỉ chấp nhận JPG, PNG, GIF hoặc WEBP.';
                return $current;
            }
            if ((int) $_FILES['image']['size'] > 4 * 1024 * 1024) {
                $this->errors[] = 'Ảnh tối đa 4MB.';
                return $current;
            }

            $this->ensureUploadDir();
            $path = uploadFile($_FILES['image'], 'uploads/articles/');
            if ($path === null) {
                $this->errors[] = 'Không lưu được ảnh tải lên.';
                return $current;
            }
            return $path;
        }

        $imageUrl = postString('image_url');
        if ($imageUrl !== '') {
            if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                $this->errors[] = 'Đường dẫn ảnh không hợp lệ.';
                return $current;
            }
            return $imageUrl;
        }

        if (postString('remove_image') === '1') {
            $this->removeUploadedImage($current);
            return null;
        }

        return $current;
    }

    private function ensureUploadDir(): void
    {
        $dir = PATH_ROOT . 'uploads/articles';
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    private function removeUploadedImage(?string $image): void
    {
        if ($image && str_starts_with($image, 'uploads/')) {
            deleteFile($image);
        }
    }
}

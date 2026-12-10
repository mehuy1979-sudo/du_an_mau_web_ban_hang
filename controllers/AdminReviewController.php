<?php
// Quản trị đánh giá: danh sách, ẩn/hiện, xóa
class AdminReviewController
{
    public $modelReview;

    public function __construct()
    {
        $this->modelReview = new ReviewModel();
    }

    // Danh sách đánh giá
    public function index()
    {
        requireAdmin();

        $title   = 'Đánh giá';
        $perPage = 10;
        $keyword = getString('keyword');
        $status  = getString('status');
        $rating  = getInt('rating', 0);

        if ($status !== '0' && $status !== '1') {
            $status = '';
        }
        if ($rating < 1 || $rating > 5) {
            $rating = 0;
        }

        $total      = $this->modelReview->countAdmin($keyword, $status, $rating);
        $pagination = paginate($total, $perPage, getInt('page', 1));
        $reviews    = $this->modelReview->getAdminPaginated(
            $pagination['per_page'],
            $pagination['offset'],
            $keyword,
            $status,
            $rating
        );

        $filters = ['keyword' => $keyword, 'status' => $status, 'rating' => $rating];

        require_once './views/admin/reviews/index.php';
    }

    // Ẩn / hiện đánh giá
    public function toggleStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-danh-gia');
        }
        requireAdmin();
        verifyCsrf();

        $id     = getInt('id', 0);
        $review = $this->modelReview->findById($id);

        if (!$review) {
            setFlash('danger', 'Đánh giá không tồn tại.');
            redirect('?act=admin-danh-gia');
        }

        $newStatus = (int) $review['status'] === 1 ? 0 : 1;
        $this->modelReview->setStatus($id, $newStatus);
        setFlash('success', $newStatus === 1 ? 'Đã hiển thị đánh giá.' : 'Đã ẩn đánh giá.');

        redirect($this->backUrl());
    }

    // Xóa đánh giá
    public function destroy()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-danh-gia');
        }
        requireAdmin();
        verifyCsrf();

        $id     = getInt('id', 0);
        $review = $this->modelReview->findById($id);

        if (!$review) {
            setFlash('danger', 'Đánh giá không tồn tại.');
            redirect('?act=admin-danh-gia');
        }

        $this->modelReview->delete($id);
        setFlash('success', 'Đã xóa đánh giá.');
        redirect($this->backUrl());
    }

    // Giữ lại bộ lọc khi điều hướng về danh sách
    private function backUrl(): string
    {
        $rating = getInt('rating', 0);
        $query = array_filter([
            'act'     => 'admin-danh-gia',
            'keyword' => getString('keyword') ?: null,
            'status'  => in_array(getString('status'), ['0', '1'], true) ? getString('status') : null,
            'rating'  => ($rating >= 1 && $rating <= 5) ? $rating : null,
            'page'    => getInt('page', 1) > 1 ? getInt('page', 1) : null,
        ], fn($v) => $v !== null);

        return '?' . http_build_query($query);
    }
}

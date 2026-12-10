<?php
// Đánh giá sản phẩm: gửi / cập nhật bình luận + số sao (yêu cầu đăng nhập)
class ReviewController
{
    public $modelReview;
    public $modelProduct;

    public function __construct()
    {
        $this->modelReview  = new ReviewModel();
        $this->modelProduct = new ProductModel();
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=san-pham');
        }
        verifyCsrf();
        requireLogin();

        $productId = (int) postString('product_id');
        $rating    = (int) postString('rating', '0');
        $content   = postString('content');

        $product = $this->modelProduct->find($productId);
        if (!$product) {
            setFlash('danger', 'Sản phẩm không tồn tại hoặc đã ngừng bán.');
            redirect('?act=san-pham');
        }

        $back = '?act=san-pham-chi-tiet&id=' . $productId . '#danh-gia';

        if ($rating < 1 || $rating > 5) {
            setFlash('warning', 'Vui lòng chọn số sao từ 1 đến 5.');
            redirect($back);
        }

        if ($content !== '' && mb_strlen($content) > 1000) {
            setFlash('warning', 'Bình luận tối đa 1000 ký tự.');
            redirect($back);
        }

        $this->modelReview->save(
            $productId,
            (int) currentUser()['id'],
            $rating,
            $content !== '' ? $content : null
        );

        setFlash('success', 'Cảm ơn bạn đã đánh giá sản phẩm.');
        redirect($back);
    }
}

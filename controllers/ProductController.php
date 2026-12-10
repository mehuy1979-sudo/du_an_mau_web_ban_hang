<?php
// Trang chủ: banner, danh mục, sản phẩm mới / nổi bật
class ProductController
{
    public $modelProduct;
    public $modelCategory;

    public $modelReview;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
        $this->modelCategory = new CategoryModel();
        $this->modelReview = new ReviewModel();
    }

    public function Home()
    {
        $title = 'Nước Hoa Chính Hãng';
        $categories = $this->modelCategory->getAll();
        $newProducts = $this->modelProduct->getNewProducts(8);
        $featuredProducts = $this->modelProduct->getFeaturedProducts(4);
        require_once './views/trangchu.php';
    }

    // Danh sách sản phẩm có phân trang, lọc theo danh mục, tìm kiếm
    public function Products()
    {
        $perPage = 12;
        $categoryId = getInt('category', 0);
        $keyword = getString('keyword');
        $category = $categoryId > 0 ? $this->modelCategory->find($categoryId) : null;

        $title = $category ? 'Danh mục: ' . $category['name'] : 'Sản phẩm';
        if ($keyword !== '') {
            $title = 'Kết quả tìm kiếm: "' . $keyword . '"';
        }

        $total = $this->modelProduct->countProducts($categoryId, $keyword);
        $pagination = paginate($total, $perPage, getInt('page', 1));

        $products = $this->modelProduct->getProductsPaginated(
            $pagination['per_page'],
            $pagination['offset'],
            $categoryId,
            $keyword
        );
        $categories = $this->modelCategory->getAll();

        require_once './views/product/list.php';
    }

    // Chi tiết sản phẩm
    public function Detail()
    {
        $id = getInt('id', 0);
        $product = $this->modelProduct->find($id);

        if (!$product) {
            http_response_code(404);
            setFlash('danger', 'Sản phẩm không tồn tại hoặc đã ngừng bán.');
            redirect('?act=san-pham');
        }

        $title = $product['name'];
        $reviewSummary  = $this->modelReview->getSummary($id);
        $reviewBreakdown = $this->modelReview->getBreakdown($id);
        $reviews        = $this->modelReview->getByProduct($id);
        $myReview       = isLoggedIn()
            ? $this->modelReview->findByUserAndProduct($id, (int) currentUser()['id'])
            : null;
        $relatedProducts = $this->modelProduct->getRelated((int) $product['category_id'], $id, 4);

        require_once './views/product/detail.php';
    }
}

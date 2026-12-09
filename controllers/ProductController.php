<?php
// Trang chủ: banner, danh mục, sản phẩm mới / nổi bật
class ProductController
{
    public $modelProduct;
    public $modelCategory;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
        $this->modelCategory = new CategoryModel();
    }

    public function Home()
    {
        $title = 'Nước Hoa Chính Hãng';
        $categories = $this->modelCategory->getAll();
        $newProducts = $this->modelProduct->getNewProducts(8);
        $featuredProducts = $this->modelProduct->getFeaturedProducts(4);
        require_once './views/trangchu.php';
    }

    // Danh sách sản phẩm có phân trang
    public function Products()
    {
        $title = 'Sản phẩm';
        $perPage = 12;

        $total = $this->modelProduct->countProducts();
        $pagination = paginate($total, $perPage, getInt('page', 1));

        $products = $this->modelProduct->getProductsPaginated($pagination['per_page'], $pagination['offset']);
        $categories = $this->modelCategory->getAll();

        require_once './views/product/list.php';
    }
}

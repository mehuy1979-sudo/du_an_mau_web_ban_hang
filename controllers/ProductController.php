<?php
// Trang chủ: banner, danh mục, sản phẩm mới / nổi bật
class ProductController
{
    public $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
    }

    public function Home()
    {
        $title = 'Nước Hoa Chính Hãng';
        require_once './views/trangchu.php';
    }
}

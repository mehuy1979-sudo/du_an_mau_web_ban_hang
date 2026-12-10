<?php
// Quản trị danh mục sản phẩm: danh sách, thêm, sửa, xóa
class AdminCategoryController
{
    public $modelCategory;
    public $errors = [];

    public function __construct()
    {
        $this->modelCategory = new CategoryModel();
    }

    // Danh sách danh mục kèm số sản phẩm
    public function index()
    {
        requireAdmin();

        $title = 'Danh mục';
        $categories = $this->modelCategory->getAll();
        foreach ($categories as &$category) {
            $category['product_count'] = $this->modelCategory->countProducts((int) $category['id']);
        }
        unset($category);

        require_once './views/admin/categories/index.php';
    }

    // Form thêm mới
    public function create()
    {
        requireAdmin();

        $title = 'Thêm danh mục';
        $category = ['id' => 0, 'name' => '', 'description' => ''];
        $errors = $this->errors;
        $action = '?act=admin-danh-muc-luu';

        require_once './views/admin/categories/form.php';
    }

    // Lưu danh mục mới
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-danh-muc');
        }
        requireAdmin();
        verifyCsrf();

        $name = postString('name');
        $description = postString('description');

        if ($name === '') {
            $this->errors[] = 'Vui lòng nhập tên danh mục.';
        } elseif (mb_strlen($name) > 100) {
            $this->errors[] = 'Tên danh mục tối đa 100 ký tự.';
        } elseif ($this->modelCategory->existsByName($name)) {
            $this->errors[] = 'Danh mục "' . $name . '" đã tồn tại.';
        }

        if ($this->errors) {
            $title = 'Thêm danh mục';
            $category = ['id' => 0, 'name' => $name, 'description' => $description];
            $errors = $this->errors;
            $action = '?act=admin-danh-muc-luu';
            require_once './views/admin/categories/form.php';
            return;
        }

        $this->modelCategory->create($name, $description !== '' ? $description : null);
        setFlash('success', 'Đã thêm danh mục "' . $name . '".');
        redirect('?act=admin-danh-muc');
    }

    // Form sửa
    public function edit()
    {
        requireAdmin();

        $id = getInt('id', 0);
        $category = $this->modelCategory->find($id);

        if (!$category) {
            setFlash('danger', 'Danh mục không tồn tại.');
            redirect('?act=admin-danh-muc');
        }

        $title = 'Sửa danh mục';
        $errors = $this->errors;
        $action = '?act=admin-danh-muc-cap-nhat&id=' . $id;

        require_once './views/admin/categories/form.php';
    }

    // Cập nhật danh mục
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-danh-muc');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $category = $this->modelCategory->find($id);

        if (!$category) {
            setFlash('danger', 'Danh mục không tồn tại.');
            redirect('?act=admin-danh-muc');
        }

        $name = postString('name');
        $description = postString('description');

        if ($name === '') {
            $this->errors[] = 'Vui lòng nhập tên danh mục.';
        } elseif (mb_strlen($name) > 100) {
            $this->errors[] = 'Tên danh mục tối đa 100 ký tự.';
        } elseif ($this->modelCategory->existsByNameExcept($name, $id)) {
            $this->errors[] = 'Danh mục "' . $name . '" đã tồn tại.';
        }

        if ($this->errors) {
            $title = 'Sửa danh mục';
            $category = ['id' => $id, 'name' => $name, 'description' => $description];
            $errors = $this->errors;
            $action = '?act=admin-danh-muc-cap-nhat&id=' . $id;
            require_once './views/admin/categories/form.php';
            return;
        }

        $this->modelCategory->update($id, $name, $description !== '' ? $description : null);
        setFlash('success', 'Đã cập nhật danh mục "' . $name . '".');
        redirect('?act=admin-danh-muc');
    }

    // Xóa danh mục (chặn nếu còn sản phẩm)
    public function destroy()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-danh-muc');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $category = $this->modelCategory->find($id);

        if (!$category) {
            setFlash('danger', 'Danh mục không tồn tại.');
            redirect('?act=admin-danh-muc');
        }

        if ($this->modelCategory->countProducts($id) > 0) {
            setFlash('warning', 'Không thể xóa: danh mục vẫn còn sản phẩm.');
            redirect('?act=admin-danh-muc');
        }

        $this->modelCategory->delete($id);
        setFlash('success', 'Đã xóa danh mục "' . $category['name'] . '".');
        redirect('?act=admin-danh-muc');
    }
}

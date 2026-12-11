<?php
// Bài viết public: danh sách và chi tiết
class ArticleController
{
    public $modelArticle;

    public function __construct()
    {
        $this->modelArticle = new ArticleModel();
    }

    public function index()
    {
        $perPage = 6;
        $total   = $this->modelArticle->countPublished();
        $pagination = paginate($total, $perPage, getInt('page', 1));
        $articles = $this->modelArticle->getPublishedPaginated($pagination['per_page'], $pagination['offset']);

        $title = 'Bài viết';
        require_once './views/article/list.php';
    }

    public function detail()
    {
        $slug = getString('slug');
        $article = $slug !== ''
            ? $this->modelArticle->findPublishedBySlug($slug)
            : $this->modelArticle->findPublished(getInt('id', 0));

        if (!$article) {
            setFlash('warning', 'Bài viết không tồn tại hoặc đã được ẩn.');
            redirect('?act=bai-viet');
        }

        $related = $this->modelArticle->getLatestPublished(3, (int) $article['id']);
        $title = $article['title'];
        require_once './views/article/detail.php';
    }
}

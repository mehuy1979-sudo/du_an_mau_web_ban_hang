<?php
$title = $title ?? 'Nước Hoa Chính Hãng';
require_once './views/layout/header.php';
?>

<div class="hero-banner p-5 text-center">
    <h1 class="display-5"><?= e($title) ?></h1>
    <p class="lead mb-0">Hương thơm đẳng cấp cho phong cách của bạn.</p>
</div>

<?php require_once './views/layout/footer.php'; ?>

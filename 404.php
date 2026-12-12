<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="lw-404">
    <div class="lw-404-inner">
        <div class="lw-404-code">404</div>
        <p class="lw-404-text">页面不存在或已被删除</p>
        <a href="<?php $this->options->siteUrl(); ?>" class="lw-404-btn">返回首页</a>
    </div>
</div>

<?php $this->need('footer.php'); ?>

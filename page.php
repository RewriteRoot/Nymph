<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<main class="lw-main">
    <div class="lw-page-content">
        <h1><?php echo htmlspecialchars($this->title, ENT_QUOTES); ?></h1>
        <p class="lw-page-date"><?php echo lwIcon('clock'); ?> <?php $this->date('Y年m月d日'); ?></p>
        <div class="lw-page-body">
            <?php ob_start(); $this->content(); echo lwLazyContent(ob_get_clean()); ?>
        </div>
    </div>
</main>

<?php $this->need('footer.php'); ?>

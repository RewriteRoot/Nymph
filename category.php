<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<main class="lw-main">
    <!-- Category Header -->
    <div class="lw-category-header">
        <h1><?php $this->archiveTitle('', '', ''); ?></h1>
        <span class="count">(<?php echo $this->getTotal(); ?> 篇文章)</span>
    </div>

    <!-- Masonry Grid -->
    <div class="masonry-grid">
        <?php if ($this->have()): ?>
        <?php while($this->next()): ?>
        <div class="masonry-item">
            <a href="<?php $this->permalink(); ?>" class="lw-card">
                <img src="<?php echo getThumb($this); ?>" alt="<?php $this->title(); ?>" loading="lazy">
                <div class="lw-card-overlay">
                    <h3 class="lw-card-title"><?php $this->title(); ?></h3>
                    <div class="lw-card-meta">
                        <span><?php echo lwIcon('clock'); ?> <?php $this->date('Y年m月d日'); ?></span>
                        <?php if (function_exists('the_views')): ?><span><?php echo lwIcon('eye'); ?> <?php the_views(); ?></span><?php endif; ?>
                    </div>
                </div>
            </a>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="lw-empty" style="column-span:all;">暂无文章</div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php $this->pageNav('&lsaquo;', '&rsaquo;', 1, '...', [
        'wrapTag'   => 'nav',
        'wrapClass' => 'lw-pagination',
        'itemTag'   => '',
        'currentClass' => 'current',
        'prevClass' => '',
        'nextClass' => '',
    ]); ?>
</main>

<?php $this->need('footer.php'); ?>

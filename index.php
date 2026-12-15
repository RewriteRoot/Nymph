<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * Nymph - 一款专为图片而生的TP主题，Typecho 瀑布流布局图片类主题
 *
 * @package Nymph
 * @author RewriteRoot
 * @version 1.2.0
 */
?>
<?php $this->need('header.php'); ?>

<main class="lw-main">
    <!-- Masonry Grid -->
    <div class="masonry-grid">
        <?php if ($this->have()): ?>
        <?php $phRatios = ['3 / 4', '4 / 3', '1 / 1', '4 / 5', '3 / 4', '8 / 5', '1 / 1', '4 / 3']; $phIdx = 0; ?>
        <?php while($this->next()): ?>
        <div class="masonry-item">
            <a href="<?php $this->permalink(); ?>" class="lw-card lw-card-hidden">
                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" data-src="<?php echo htmlspecialchars(getThumb($this), ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($this->title, ENT_QUOTES); ?>" class="lw-lazy" style="aspect-ratio:<?php echo $phRatios[$phIdx++ % count($phRatios)]; ?>;" onerror="this.classList.remove('lw-img-error');this.classList.add('lw-img-loaded');this.src='<?php Helper::options()->themeUrl(); ?>/assets/images/thumb.jpg';this.onerror=null;">
                <noscript><img src="<?php echo htmlspecialchars(getThumb($this), ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($this->title, ENT_QUOTES); ?>"></noscript>
                <div class="lw-card-overlay">
                    <h3 class="lw-card-title"><?php echo htmlspecialchars($this->title, ENT_QUOTES); ?></h3>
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

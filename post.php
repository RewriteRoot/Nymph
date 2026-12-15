<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<main class="lw-main">
    <article>
        <!-- Post Header -->
        <div class="lw-post-header">
            <h1 class="lw-post-title"><?php echo htmlspecialchars($this->title, ENT_QUOTES); ?></h1>
            <div class="lw-post-meta">
                <span><?php echo lwIcon('clock'); ?> <?php $this->date('Y年m月d日'); ?></span>
                <?php if (function_exists('the_views')): ?><span><?php echo lwIcon('eye'); ?> <?php the_views(); ?></span><?php endif; ?>
                <span><?php echo lwIcon('folder'); ?> <?php $this->category(','); ?></span>
            </div>
        </div>

        <!-- Post Images Masonry -->
        <?php $images = getPostImages($this); ?>
        <?php if (!empty($images)): ?>
        <?php
        // 每页张数（后台可配），由 JS 分页：首屏只加载第一页，其余随翻页加载
        $imgPageSize = max(1, intval(Helper::options()->postImagesPerPage ?? 12));
        $imgTotalPages = intval(ceil(count($images) / $imgPageSize));
        $phRatios = ['3 / 4', '4 / 3', '1 / 1', '4 / 5', '3 / 4', '8 / 5', '1 / 1', '4 / 3'];
        ?>
        <div class="masonry-grid" style="margin-bottom:24px;" data-page-size="<?php echo $imgPageSize; ?>">
            <?php foreach ($images as $i => $img): ?>
            <div class="masonry-item">
                <div class="lw-card lw-card-hidden" style="cursor:default;">
                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" data-src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($this->title, ENT_QUOTES); ?> - 图片 <?php echo $i + 1; ?>" class="lw-lazy" style="aspect-ratio:<?php echo $phRatios[$i % count($phRatios)]; ?>;">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <!-- If no images extracted, show content normally -->
        <div class="lw-page-content">
            <div class="lw-page-body">
                <?php ob_start(); $this->content(); echo lwLazyContent(ob_get_clean()); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Download Buttons -->
        <?php
        $options = Helper::options();
        $dl1Field = $options->downloadField1 ?? 'download1';
        $dl1Label = $options->downloadLabel1 ?? '网盘下载';
        $dl2Field = $options->downloadField2 ?? 'download2';
        $dl2Label = $options->downloadLabel2 ?? '网盘下载';
        $dl1 = isset($this->fields->{$dl1Field}) ? $this->fields->{$dl1Field} : '';
        $dl2 = isset($this->fields->{$dl2Field}) ? $this->fields->{$dl2Field} : '';
        ?>
        <?php if ($dl1 || $dl2): ?>
        <div class="lw-download-area">
            <?php if ($dl1): ?>
            <a href="<?php echo htmlspecialchars($dl1); ?>" class="lw-download-btn" target="_blank" rel="noopener noreferrer">
                <?php echo lwIcon('download'); ?> <?php echo htmlspecialchars($dl1Label); ?>
            </a>
            <?php endif; ?>
            <?php if ($dl2): ?>
            <a href="<?php echo htmlspecialchars($dl2); ?>" class="lw-download-btn" target="_blank" rel="noopener noreferrer">
                <?php echo lwIcon('download'); ?> <?php echo htmlspecialchars($dl2Label); ?>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Page Navigation -->
        <div class="lw-post-nav">
            <?php if (!empty($images) && $imgTotalPages > 1): ?>
            <!-- 图片翻页按钮（图片文章）：替代上一篇/下一篇 -->
            <button type="button" id="lw-img-pager-prev" class="lw-post-nav-btn disabled" aria-label="上一页"><?php echo lwIcon('arrow-left'); ?></button>
            <span id="lw-img-pager-indicator" class="lw-img-pager-indicator">1 / <?php echo $imgTotalPages; ?></span>
            <button type="button" id="lw-img-pager-next" class="lw-post-nav-btn" aria-label="下一页"><?php echo lwIcon('arrow-right'); ?></button>
            <?php else: ?>
            <?php
            // 直接查询相邻文章，渲染为纯箭头小方块
            $db = \Typecho\Db::get();
            $prevPost = $db->fetchRow($db->select('cid, slug, title, created')
                ->from('table.contents')
                ->where('table.contents.created < ?', $this->created)
                ->where('table.contents.status = ?', 'publish')
                ->where('table.contents.type = ?', 'post')
                ->order('table.contents.created', \Typecho\Db::SORT_DESC)
                ->limit(1));
            $nextPost = $db->fetchRow($db->select('cid, slug, title, created')
                ->from('table.contents')
                ->where('table.contents.created > ?', $this->created)
                ->where('table.contents.status = ?', 'publish')
                ->where('table.contents.type = ?', 'post')
                ->order('table.contents.created', \Typecho\Db::SORT_ASC)
                ->limit(1));
            ?>
            <?php if ($prevPost): ?>
            <a href="<?php echo buildPostPermalink($prevPost); ?>" class="lw-post-nav-btn" title="上一篇" aria-label="上一篇"><?php echo lwIcon('arrow-left'); ?></a>
            <?php else: ?>
            <span class="lw-post-nav-btn disabled"><?php echo lwIcon('arrow-left'); ?></span>
            <?php endif; ?>
            <?php if ($nextPost): ?>
            <a href="<?php echo buildPostPermalink($nextPost); ?>" class="lw-post-nav-btn" title="下一篇" aria-label="下一篇"><?php echo lwIcon('arrow-right'); ?></a>
            <?php else: ?>
            <span class="lw-post-nav-btn disabled"><?php echo lwIcon('arrow-right'); ?></span>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </article>

    <!-- 评论区 -->
    <?php $this->need('comments.php'); ?>
</main>

<?php $this->need('footer.php'); ?>

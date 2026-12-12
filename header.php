<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php if ($this->options->faviconUrl): ?>
    <link rel="shortcut icon" href="<?php $this->options->faviconUrl(); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap"></noscript>
    <noscript><style>.lw-card-hidden{opacity:1 !important;transform:none !important}img.lw-lazy{display:none !important}</style></noscript>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('assets/css/style.css?v=modal67'); ?>">
    <?php $this->header(); ?>
    <title><?php $this->archiveTitle([
        'category' => _t('%s'),
        'search'   => _t('搜索: %s'),
        'tag'      => _t('标签: %s'),
        'author'   => _t('%s 的文章')
    ], '', ' - '); ?><?php $this->options->title(); ?></title>
</head>
<body>

<header class="lw-header">
    <div class="lw-header-inner">
        <!-- Logo -->
        <a href="<?php $this->options->siteUrl(); ?>" class="lw-logo">
            <?php if ($this->options->logoUrl): ?>
                <img src="<?php $this->options->logoUrl(); ?>" alt="<?php $this->options->title(); ?>" style="height:28px;">
            <?php else: ?>
                <?php echo $this->options->logoText ?? 'Nymph'; ?>
            <?php endif; ?>
        </a>

        <!-- Search Trigger -->
        <button type="button" class="lw-search-trigger" id="lw-search-trigger" aria-label="搜索">
            <?php echo lwIcon('search'); ?>
        </button>
    </div>

    <!-- Search Modal -->
    <div id="lw-search-modal" class="lw-modal" aria-hidden="true">
        <div class="lw-modal-mask" data-lw-search-close></div>
        <div class="lw-modal-dialog lw-search-dialog" role="dialog" aria-modal="true">
            <div class="lw-modal-head">
                <span class="lw-modal-title">搜索</span>
                <button type="button" class="lw-modal-close" data-lw-search-close aria-label="关闭">
                    <?php echo lwIcon('x'); ?>
                </button>
            </div>
            <div class="lw-modal-body">
                <form class="lw-search-form" method="get" action="<?php $this->options->siteUrl(); ?>">
                    <input type="text" name="s" class="lw-search-input" placeholder="输入关键词…" autocomplete="off" value="<?php echo htmlspecialchars($this->request->filter('strip_tags', 'trim', 'url')->s ?? ''); ?>">
                    <button type="submit" class="lw-search-submit" aria-label="搜索">
                        <?php echo lwIcon('search'); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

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
    <noscript><style>.lw-card-hidden{opacity:1 !important;transform:none !important}img.lw-lazy{display:none !important}.lw-loading{display:none !important}</style></noscript>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('assets/css/style.css?v=pjax48'); ?>">
    <?php $this->header(); ?>
    <title><?php // 搜索词可能经 archiveTitle 原样回显，捕获后统一转义，防 </title> 闭合注入
        ob_start(); $this->archiveTitle([
        'category' => _t('%s'),
        'search'   => _t('搜索: %s'),
        'tag'      => _t('标签: %s'),
        'author'   => _t('%s 的文章')
    ], '', ' - '); echo htmlspecialchars(trim(ob_get_clean()), ENT_QUOTES); ?><?php $this->options->title(); ?></title>
</head>
<body>

<header class="lw-header">
    <div class="lw-header-inner">
        <!-- Loading 环：页面加载中旋转，完成后弧线延展成整环再模糊散开 -->
        <span id="lw-loading" class="lw-loading" aria-hidden="true">
            <svg viewBox="0 0 20 20"><circle cx="10" cy="10" r="9"/></svg>
        </span>

        <!-- Logo -->
        <a href="<?php $this->options->siteUrl(); ?>" class="lw-logo">
            <?php if ($this->options->logoUrl): ?>
                <img src="<?php $this->options->logoUrl(); ?>" alt="<?php $this->options->title(); ?>" style="height:28px;">
            <?php else: ?>
            <?php
            // Logo 文字留空回退为站名
            $lwLogoText = trim(strval($this->options->logoText ?? ''));
            echo htmlspecialchars($lwLogoText !== '' ? $lwLogoText : strval($this->options->title), ENT_QUOTES);
            ?>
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
            </div>
            <div class="lw-modal-body">
                <form class="lw-search-form" method="get" action="<?php $this->options->siteUrl(); ?>">
                    <input type="text" name="s" class="lw-search-input" placeholder="输入关键词…" autocomplete="off" value="<?php echo htmlspecialchars($this->request->filter('strip_tags', 'trim', 'url')->s ?? ''); ?>">
                    <button type="submit" class="lw-search-submit" aria-label="搜索">
                        <?php echo lwIcon('search'); ?>
                    </button>
                </form>
                <button type="button" class="lw-modal-close" data-lw-search-close aria-label="关闭">
                    <?php echo lwIcon('x'); ?>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- PJAX 内容容器：站内跳转只替换此层，头部/弹窗/脚本不重建 -->
<div id="lw-app"<?php echo lw_popup_excluded() ? ' data-lw-modal-exclude="1"' : ''; ?>>

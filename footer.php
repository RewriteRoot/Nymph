<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
</div><!-- /#lw-app -->

<footer class="lw-footer">
    <div class="lw-footer-inner">
        <div class="lw-footer-top">
            <div class="lw-footer-brand">
                <a href="<?php $this->options->siteUrl(); ?>" class="lw-footer-logo"><?php $this->options->title(); ?></a>
                <?php if ($this->options->description): ?>
                <p class="lw-footer-desc"><?php $this->options->description(); ?></p>
                <?php endif; ?>
            </div>
            <div class="lw-footer-actions">
                <?php
                // 社交按钮：填写了链接才显示
                $socialEmail = trim(strval($this->options->socialEmail ?? ''));
                $socialEmailHref = '';
                if ($socialEmail !== '') {
                    $socialEmailHref = (strpos($socialEmail, 'mailto:') === 0 || strpos($socialEmail, '://') !== false) ? $socialEmail : 'mailto:' . $socialEmail;
                }
                $socialItems = [
                    'github'    => ['url' => trim(strval($this->options->socialGithub ?? '')),    'label' => 'GitHub'],
                    'twitter'   => ['url' => trim(strval($this->options->socialTwitter ?? '')),   'label' => 'X (Twitter)'],
                    'bilibili'  => ['url' => trim(strval($this->options->socialBilibili ?? '')),  'label' => 'Bilibili'],
                    'youtube'   => ['url' => trim(strval($this->options->socialYoutube ?? '')),   'label' => 'YouTube'],
                    'instagram' => ['url' => trim(strval($this->options->socialInstagram ?? '')), 'label' => 'Instagram'],
                    'telegram'  => ['url' => trim(strval($this->options->socialTelegram ?? '')),  'label' => 'Telegram'],
                ];
                $hasEmail = $socialEmailHref !== '';
                ?>
                <?php if (array_filter(array_column($socialItems, 'url')) || $hasEmail) : ?>
                <div class="lw-footer-social">
                    <?php foreach ($socialItems as $key => $item) : ?>
                    <?php if ($item['url'] !== '') : ?>
                    <a href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES); ?>" target="_blank" rel="noopener" aria-label="<?php echo $item['label']; ?>" title="<?php echo $item['label']; ?>">
                        <?php echo lwIcon($key); ?>
                    </a>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if ($hasEmail) : ?>
                    <a href="<?php echo htmlspecialchars($socialEmailHref, ENT_QUOTES); ?>" aria-label="Email" title="Email">
                        <?php echo lwIcon('mail'); ?>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php
                // 自定义按钮：文字和链接都填写才显示
                $customBtns = [
                    ['text' => trim(strval($this->options->customBtnText ?? '')),  'url' => trim(strval($this->options->customBtnUrl ?? ''))],
                    ['text' => trim(strval($this->options->customBtn2Text ?? '')), 'url' => trim(strval($this->options->customBtn2Url ?? ''))],
                    ['text' => trim(strval($this->options->customBtn3Text ?? '')), 'url' => trim(strval($this->options->customBtn3Url ?? ''))],
                ];
                $validCustomBtns = [];
                foreach ($customBtns as $cb) {
                    if ($cb['text'] !== '' && $cb['url'] !== '') {
                        $validCustomBtns[] = $cb;
                    }
                }
                ?>
                <?php if (!empty($validCustomBtns)) : ?>
                <div class="lw-footer-custom-row">
                    <?php foreach ($validCustomBtns as $cb) : ?>
                    <a href="<?php echo htmlspecialchars($cb['url'], ENT_QUOTES); ?>" target="_blank" rel="noopener" class="lw-footer-custom-btn"><?php echo htmlspecialchars($cb['text']); ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="lw-footer-bottom">
            <p class="lw-footer-copy">
                &copy; <?php echo date('Y'); ?> <?php $this->options->title(); ?>
            </p>
            <a class="lw-footer-rss" href="<?php $this->options->siteUrl(); ?>feed/">RSS</a>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button id="lw-back-top" class="lw-back-top" aria-label="回到顶部" title="回到顶部">
    <?php echo lwIcon('arrow-up'); ?>
</button>

<?php
$popupEnabled = strval($this->options->popupEnabled ?? '0');
$popupTitle = trim(strval($this->options->popupTitle ?? ''));
$popupContent = trim(strval($this->options->popupContent ?? ''));
$popupDelay = intval($this->options->popupDelay ?? 1);
$popupEveryTime = strval($this->options->popupEveryTime ?? '1');
$popupTodayEnable = strval($this->options->popupTodayEnable ?? '1');
$popupCloseBtn = trim(strval($this->options->popupCloseBtn ?? ''));
$agreeEnabled = strval($this->options->agreeEnabled ?? '0');
$agreeTitle = trim(strval($this->options->agreeTitle ?? ''));
$agreeContent = trim(strval($this->options->agreeContent ?? ''));
$agreeText = trim(strval($this->options->agreeText ?? ''));
$agreeBtn = trim(strval($this->options->agreeBtn ?? ''));
$agreeForce = strval($this->options->agreeForce ?? '0');
$agreeDelay = intval($this->options->agreeDelay ?? 1);
// 弹窗 DOM 始终渲染，是否弹出由 JS 按当前页（含 PJAX 换页后的页）的排除标志决定
?>

<?php if ($popupEnabled === '1' && ($popupTitle !== '' || $popupContent !== '')) : ?>
<!-- 公告弹窗 -->
<div id="lw-modal" class="lw-modal" aria-hidden="true"
    data-delay="<?php echo max(0, $popupDelay); ?>"
    data-everytime="<?php echo $popupEveryTime === '0' ? '0' : '1'; ?>"
    data-today="<?php echo $popupTodayEnable === '0' ? '0' : '1'; ?>">
    <div class="lw-modal-mask" data-lw-modal-close></div>
    <div class="lw-modal-dialog" role="dialog" aria-modal="true">
        <div class="lw-modal-head">
            <span class="lw-modal-title"><?php echo htmlspecialchars($popupTitle); ?></span>
            <?php if ($popupCloseBtn === '') : ?>
            <button type="button" class="lw-modal-close" data-lw-modal-close aria-label="关闭">
                <?php echo lwIcon('x'); ?>
            </button>
            <?php endif; ?>
        </div>
        <div class="lw-modal-body"><?php echo $popupContent; ?></div>
        <?php if ($popupCloseBtn !== '' || $popupTodayEnable === '1') : ?>
        <div class="lw-modal-foot">
            <?php if ($popupTodayEnable === '1') : ?>
            <label class="lw-modal-agree">
                <input type="checkbox" id="lw-modal-today-check">
                <span class="lw-modal-agree-text">不再提醒</span>
            </label>
            <?php endif; ?>
            <?php if ($popupCloseBtn !== '') : ?>
            <button type="button" class="lw-modal-btn" data-lw-modal-close><?php echo htmlspecialchars($popupCloseBtn); ?></button>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php if ($agreeEnabled === '1' && ($agreeTitle !== '' || $agreeContent !== '' || $agreeText !== '')) : ?>
<!-- 协议弹窗 -->
<div id="lw-agree-modal" class="lw-modal" aria-hidden="true"
    data-delay="<?php echo max(0, $agreeDelay); ?>"
    data-force="<?php echo $agreeForce === '1' ? '1' : '0'; ?>"
    data-geetest="<?php echo (strval($this->options->geetestAgreeEnabled) === '1' && trim(strval($this->options->geetestAgreeId)) !== '') ? '1' : '0'; ?>">
    <div class="lw-modal-mask" <?php if ($agreeForce !== '1') : ?>data-lw-agree-close<?php endif; ?>></div>
    <div class="lw-modal-dialog" role="dialog" aria-modal="true">
        <div class="lw-modal-head">
            <span class="lw-modal-title"><?php echo htmlspecialchars($agreeTitle); ?></span>
            <?php if ($agreeForce !== '1') : ?>
            <button type="button" class="lw-modal-close" data-lw-agree-close aria-label="关闭">
                <?php echo lwIcon('x'); ?>
            </button>
            <?php endif; ?>
        </div>
        <?php if ($agreeContent !== '') : ?>
        <div class="lw-modal-body"><?php echo $agreeContent; ?></div>
        <?php endif; ?>
        <?php if ($agreeText !== '' || $agreeBtn !== '') : ?>
        <div class="lw-modal-foot">
            <?php if ($agreeText !== '') : ?>
            <label class="lw-modal-agree">
                <input type="checkbox" id="lw-agree-check">
                <span class="lw-modal-agree-text"><?php echo $agreeText; ?></span>
            </label>
            <?php endif; ?>
            <?php if ($agreeBtn !== '') : ?>
            <button type="button" id="lw-agree-btn" class="lw-modal-btn" <?php if ($agreeText !== '') : ?>disabled<?php endif; ?>><?php echo htmlspecialchars($agreeBtn); ?></button>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<script>
var LW_GEETEST = {
    comment: {
        // 与服务端校验钩子（themeInit，需 id+key 同时非空）保持一致，
        // 避免前端弹验证而后端未注册校验、验证结果形同虚设
        enabled: <?php echo (strval($this->options->geetestCommentEnabled) === '1' && trim(strval($this->options->geetestCommentId)) !== '' && trim(strval($this->options->geetestCommentKey)) !== '') ? 'true' : 'false'; ?>,
        id: <?php echo json_encode(trim(strval($this->options->geetestCommentId))); ?>
    },
    agree: {
        enabled: <?php echo (strval($this->options->geetestAgreeEnabled) === '1' && trim(strval($this->options->geetestAgreeId)) !== '') ? 'true' : 'false'; ?>,
        id: <?php echo json_encode(trim(strval($this->options->geetestAgreeId))); ?>
    }
};
</script>
<script src="<?php $this->options->themeUrl('assets/js/main.min.js?v=pjax63'); ?>"></script>
<?php $this->footer(); ?>
</body>
</html>

<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * Nymph - 一款专为图片而生的TP主题，Typecho 瀑布流布局图片类主题
 *
 * @package Nymph
 * @author RewriteRoot
 * @version 1.2.0
 */

// 当前页面是否命中「不显示弹窗的页面」排除列表（header/footer 共用，按 slug 或路径段匹配，忽略 .html 后缀）
function lw_popup_excluded()
{
    $exclude = trim(strval(Helper::options()->popupExclude ?? ''));
    if ($exclude === '') {
        return false;
    }
    $currentPath = str_replace(['.html', '.htm'], '', strval(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)));
    $pathSegs = explode('/', trim($currentPath, '/'));
    foreach (preg_split('/[\s,，、]+/u', $exclude) as $item) {
        $item = trim(str_replace(['.html', '.htm'], '', $item), '/');
        if ($item !== '' && in_array($item, $pathSegs, true)) {
            return true;
        }
    }
    return false;
}

function themeConfig($form)
{
    $logoText = new \Typecho\Widget\Helper\Form\Element\Text(
        'logoText',
        NULL,
        'Nymph',
        _t('站点 Logo 文字'),
        _t('显示在左上角的 Logo 文字')
    );
    $form->addInput($logoText);

    $logoUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'logoUrl',
        NULL,
        '',
        _t('Logo 图片地址'),
        _t('留空则使用文字 Logo，填写地址则显示图片 Logo')
    );
    $form->addInput($logoUrl);

    $faviconUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'faviconUrl',
        NULL,
        '',
        _t('Favicon 地址'),
        _t('浏览器标签页小图标地址')
    );
    $form->addInput($faviconUrl);

    $socialGithub = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialGithub',
        NULL,
        '',
        _t('社交链接 - GitHub'),
        _t('填入完整链接，留空不显示该按钮')
    );
    $form->addInput($socialGithub);

    $socialTwitter = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialTwitter',
        NULL,
        '',
        _t('社交链接 - X (Twitter)'),
        _t('填入完整链接，留空不显示该按钮')
    );
    $form->addInput($socialTwitter);

    $socialBilibili = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialBilibili',
        NULL,
        '',
        _t('社交链接 - Bilibili'),
        _t('填入完整链接，留空不显示该按钮')
    );
    $form->addInput($socialBilibili);

    $socialYoutube = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialYoutube',
        NULL,
        '',
        _t('社交链接 - YouTube'),
        _t('填入完整链接，留空不显示该按钮')
    );
    $form->addInput($socialYoutube);

    $socialInstagram = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialInstagram',
        NULL,
        '',
        _t('社交链接 - Instagram'),
        _t('填入完整链接，留空不显示该按钮')
    );
    $form->addInput($socialInstagram);

    $socialTelegram = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialTelegram',
        NULL,
        '',
        _t('社交链接 - Telegram'),
        _t('填入完整链接，留空不显示该按钮')
    );
    $form->addInput($socialTelegram);

    $socialEmail = new \Typecho\Widget\Helper\Form\Element\Text(
        'socialEmail',
        NULL,
        '',
        _t('社交链接 - 邮箱'),
        _t('填入邮箱地址（如 a@b.com）或 mailto: 链接，留空不显示该按钮')
    );
    $form->addInput($socialEmail);

    $customBtnText = new \Typecho\Widget\Helper\Form\Element\Text(
        'customBtnText',
        NULL,
        '',
        _t('自定义按钮 - 文字'),
        _t('页脚自定义长方形按钮的显示文字，留空则不显示该按钮')
    );
    $form->addInput($customBtnText);

    $customBtnUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'customBtnUrl',
        NULL,
        '',
        _t('自定义按钮 - 链接'),
        _t('页脚自定义长方形按钮的跳转链接')
    );
    $form->addInput($customBtnUrl);

    $customBtn2Text = new \Typecho\Widget\Helper\Form\Element\Text(
        'customBtn2Text',
        NULL,
        '',
        _t('自定义按钮 2 - 文字'),
        _t('文字和链接都填写才显示，留空隐藏')
    );
    $form->addInput($customBtn2Text);

    $customBtn2Url = new \Typecho\Widget\Helper\Form\Element\Text(
        'customBtn2Url',
        NULL,
        '',
        _t('自定义按钮 2 - 链接'),
        _t('文字和链接都填写才显示，留空隐藏')
    );
    $form->addInput($customBtn2Url);

    $customBtn3Text = new \Typecho\Widget\Helper\Form\Element\Text(
        'customBtn3Text',
        NULL,
        '',
        _t('自定义按钮 3 - 文字'),
        _t('文字和链接都填写才显示，留空隐藏')
    );
    $form->addInput($customBtn3Text);

    $customBtn3Url = new \Typecho\Widget\Helper\Form\Element\Text(
        'customBtn3Url',
        NULL,
        '',
        _t('自定义按钮 3 - 链接'),
        _t('文字和链接都填写才显示，留空隐藏')
    );
    $form->addInput($customBtn3Url);

    $postsPerPage = new \Typecho\Widget\Helper\Form\Element\Text(
        'postsPerPage',
        NULL,
        '12',
        _t('每页文章数'),
        _t('首页和分类页每页显示的文章数量')
    );
    $form->addInput($postsPerPage);

    $thumbField = new \Typecho\Widget\Helper\Form\Element\Text(
        'thumbField',
        NULL,
        'thumb',
        _t('缩略图自定义字段名'),
        _t('文章缩略图的自定义字段名称，默认为 thumb')
    );
    $form->addInput($thumbField);

    $thumbStrategy = new \Typecho\Widget\Helper\Form\Element\Radio(
        'thumbStrategy',
        ['smart' => _t('智能提取'), 'direct' => _t('图床直链优先')],
        'smart',
        _t('瀑布流缩略图策略'),
        _t('智能提取：自定义字段 → 正文首图 → 附件图片 → 默认图；图床直链优先：自定义字段 → 正文图片直链 → 默认图，跳过附件数据库查询，适合全站图片托管在兰空图床等外链图床（图片链接可直接调用）的站点')
    );
    $form->addInput($thumbStrategy);

    $postImagesPerPage = new \Typecho\Widget\Helper\Form\Element\Text(
        'postImagesPerPage',
        NULL,
        '12',
        _t('文章图片每页张数'),
        _t('图片文章（瀑布流）分页加载，每页显示的图片数量，默认 12；翻页加载后续图片，节省流量与服务器压力')
    );
    $form->addInput($postImagesPerPage);

    $downloadField1 = new \Typecho\Widget\Helper\Form\Element\Text(
        'downloadField1',
        NULL,
        'download1',
        _t('下载链接字段名 1'),
        _t('文章下载链接的自定义字段名')
    );
    $form->addInput($downloadField1);

    $downloadLabel1 = new \Typecho\Widget\Helper\Form\Element\Text(
        'downloadLabel1',
        NULL,
        '网盘下载',
        _t('下载按钮文字 1'),
        _t('第一个下载按钮的显示文字')
    );
    $form->addInput($downloadLabel1);

    $downloadField2 = new \Typecho\Widget\Helper\Form\Element\Text(
        'downloadField2',
        NULL,
        'download2',
        _t('下载链接字段名 2'),
        _t('第二个下载链接的自定义字段名，留空隐藏')
    );
    $form->addInput($downloadField2);

    $downloadLabel2 = new \Typecho\Widget\Helper\Form\Element\Text(
        'downloadLabel2',
        NULL,
        '网盘下载',
        _t('下载按钮文字 2'),
        _t('第二个下载按钮的显示文字')
    );
    $form->addInput($downloadLabel2);

    // ---------- 公告弹窗 ----------
    $popupEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'popupEnabled',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '0',
        _t('公告弹窗功能'),
        _t('是否启用站点公告弹窗')
    );
    $form->addInput($popupEnabled);

    $popupTitle = new \Typecho\Widget\Helper\Form\Element\Text(
        'popupTitle',
        NULL,
        '公告',
        _t('公告弹窗标题'),
        _t('公告弹窗顶部显示的标题文字')
    );
    $form->addInput($popupTitle);

    $popupContent = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'popupContent',
        NULL,
        '',
        _t('公告弹窗内容'),
        _t('公告正文内容，支持 HTML（如图片、链接、加粗等）')
    );
    $form->addInput($popupContent);

    $popupDelay = new \Typecho\Widget\Helper\Form\Element\Text(
        'popupDelay',
        NULL,
        '1',
        _t('公告弹窗延迟时间（秒）'),
        _t('页面加载后延迟多少秒弹出，默认 1 秒；若协议弹窗未关闭，公告弹窗会等待其关闭后再弹出')
    );
    $form->addInput($popupDelay);

    $popupEveryTime = new \Typecho\Widget\Helper\Form\Element\Radio(
        'popupEveryTime',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '1',
        _t('公告每次弹出'),
        _t('开启后每次进入页面都会弹出公告弹窗；关闭后同一浏览器会话内仅弹出一次')
    );
    $form->addInput($popupEveryTime);

    $popupTodayEnable = new \Typecho\Widget\Helper\Form\Element\Radio(
        'popupTodayEnable',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '1',
        _t('公告「今天不再提醒」勾选框'),
        _t('开启后在公告弹窗底部显示勾选框，勾选并关闭弹窗后当天不再弹出，第二天恢复')
    );
    $form->addInput($popupTodayEnable);

    $popupCloseBtn = new \Typecho\Widget\Helper\Form\Element\Text(
        'popupCloseBtn',
        NULL,
        '我知道了',
        _t('公告弹窗关闭按钮文字'),
        _t('公告弹窗底部的关闭按钮文字；留空则不显示底部按钮，改回右上角 ✕ 关闭')
    );
    $form->addInput($popupCloseBtn);

    // ---------- 协议弹窗 ----------
    $agreeEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'agreeEnabled',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '0',
        _t('协议弹窗功能'),
        _t('是否启用同意服务条款专用弹窗，勾选同意后才能关闭')
    );
    $form->addInput($agreeEnabled);

    $agreeTitle = new \Typecho\Widget\Helper\Form\Element\Text(
        'agreeTitle',
        NULL,
        '服务条款',
        _t('协议弹窗标题'),
        _t('协议弹窗顶部显示的标题文字')
    );
    $form->addInput($agreeTitle);

    $agreeContent = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'agreeContent',
        NULL,
        '',
        _t('协议弹窗内容'),
        _t('协议弹窗正文内容，支持 HTML（可嵌入服务条款页链接等）')
    );
    $form->addInput($agreeContent);

    $agreeText = new \Typecho\Widget\Helper\Form\Element\Text(
        'agreeText',
        NULL,
        '我已阅读并同意 <a href="https://nymph.0ne.top/index.php/tos.html" target="_blank">《服务条款》</a>',
        _t('勾选框文字'),
        _t('支持 HTML，可将「服务条款」等文字嵌入链接')
    );
    $form->addInput($agreeText);

    $agreeBtn = new \Typecho\Widget\Helper\Form\Element\Text(
        'agreeBtn',
        NULL,
        '同意并继续',
        _t('确认按钮文字'),
        _t('勾选同意后可点击的按钮文字')
    );
    $form->addInput($agreeBtn);

    $agreeForce = new \Typecho\Widget\Helper\Form\Element\Radio(
        'agreeForce',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '0',
        _t('强制同意'),
        _t('开启后协议弹窗不显示关闭按钮，未勾选同意前无法通过其他方式关闭')
    );
    $form->addInput($agreeForce);

    $agreeDelay = new \Typecho\Widget\Helper\Form\Element\Text(
        'agreeDelay',
        NULL,
        '1',
        _t('协议弹窗延迟时间（秒）'),
        _t('页面加载后延迟多少秒弹出，默认 1 秒')
    );
    $form->addInput($agreeDelay);

    // ---------- 极验行为验证 4.0 ----------
    $geetestCommentEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'geetestCommentEnabled',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '0',
        _t('评论极验验证'),
        _t('发布评论前需通过极验行为验证 4.0 人机验证，需在极验后台创建「行为验证 4.0」项目')
    );
    $form->addInput($geetestCommentEnabled);

    $geetestCommentId = new \Typecho\Widget\Helper\Form\Element\Text(
        'geetestCommentId',
        NULL,
        '',
        _t('评论极验 ID (captchaId)'),
        _t('极验 4.0 验证 ID，填入后前台评论提交前会弹出极验验证')
    );
    $form->addInput($geetestCommentId);

    $geetestCommentKey = new \Typecho\Widget\Helper\Form\Element\Text(
        'geetestCommentKey',
        NULL,
        '',
        _t('评论极验 Key (captchaKey)'),
        _t('极验 4.0 验证 Key，仅用于服务端二次校验，不会输出到页面')
    );
    $form->addInput($geetestCommentKey);

    $geetestAgreeEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'geetestAgreeEnabled',
        ['1' => _t('开启'), '0' => _t('关闭')],
        '0',
        _t('协议弹窗极验验证'),
        _t('点击「同意并继续」时需先通过极验行为验证 4.0，通过后才视为同意')
    );
    $form->addInput($geetestAgreeEnabled);

    $geetestAgreeId = new \Typecho\Widget\Helper\Form\Element\Text(
        'geetestAgreeId',
        NULL,
        '',
        _t('协议极验 ID (captchaId)'),
        _t('协议弹窗专用的极验 4.0 验证 ID，与评论验证分开对接，可使用同一项目也可分开创建')
    );
    $form->addInput($geetestAgreeId);

    $geetestAgreeKey = new \Typecho\Widget\Helper\Form\Element\Text(
        'geetestAgreeKey',
        NULL,
        '',
        _t('协议极验 Key (captchaKey)'),
        _t('极验 4.0 验证 Key（当前预留），协议验证为前端行为验证，暂不输出到页面')
    );
    $form->addInput($geetestAgreeKey);

    // ---------- 弹窗通用 ----------
    $popupExclude = new \Typecho\Widget\Helper\Form\Element\Text(
        'popupExclude',
        NULL,
        'tos,ann',
        _t('不显示弹窗的页面'),
        _t('填入页面缩略名（slug）或路径，多个用英文逗号分隔，例如 tos,ann，公告弹窗和协议弹窗在这些页面都不会弹出')
    );
    $form->addInput($popupExclude);
}

function themeInit($archive)
{
    Helper::options()->commentsPageSize = 10;

    if ($archive->is('index') || $archive->is('category') || $archive->is('search')
        || $archive->is('tag') || $archive->is('author') || $archive->is('date')) {
        $postsPerPage = Helper::options()->postsPerPage ?? 12;
        $archive->parameter->pageSize = intval($postsPerPage);
    }

    // 评论极验：注册评论提交校验钩子
    // 同时注册到新旧两种句柄名，兼容不同 Typecho 版本的 hook 解析
    $opts = Helper::options();
    if (strval($opts->geetestCommentEnabled) === '1'
        && trim(strval($opts->geetestCommentId)) !== ''
        && trim(strval($opts->geetestCommentKey)) !== '') {
        $callback = ['NymphGeeTest', 'verify'];
        \Typecho\Plugin::factory('Widget/Feedback.php')->comment = $callback;
        \Typecho\Plugin::factory('Widget\\Feedback')->comment = $callback;
        \Typecho\Plugin::factory('Widget_Feedback')->comment = $callback;
    }
}

/**
 * 正文图片懒加载过滤器：将内容里的 img 转为占位符 + data-src，交给前端串行加载
 */
function lwLazyContent($html)
{
    if (!$html) {
        return $html;
    }
    $placeholder = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
    return preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($placeholder) {
        $tag = $m[0];
        if (strpos($tag, 'data-src=') !== false || strpos($tag, 'lw-lazy') !== false) {
            return $tag;
        }
        if (!preg_match('/\bsrc="([^"]+)"/i', $tag, $src)) {
            return $tag;
        }
        $real = $src[1];
        if (strpos($real, 'data:') === 0) {
            return $tag;
        }
        $tag = str_replace('src="' . $real . '"', 'src="' . $placeholder . '" data-src="' . $real . '"', $tag);
        if (preg_match('/\bclass="/i', $tag)) {
            $tag = preg_replace('/\bclass="/i', 'class="lw-lazy ', $tag, 1);
        } elseif (preg_match("/\bclass='/i", $tag)) {
            $tag = preg_replace("/\bclass='/i", "class='lw-lazy ", $tag, 1);
        } else {
            $tag = preg_replace('/<img\b/i', '<img class="lw-lazy"', $tag, 1);
        }
        return $tag;
    }, $html);
}

if (!class_exists('NymphGeeTest')) {
    /**
     * 极验行为验证 4.0 服务端二次校验
     */
    class NymphGeeTest
    {
        public static function verify($comment)
        {
            $opts = Helper::options();
            $captchaKey = trim(strval($opts->geetestCommentKey));

            $lotNumber = isset($_POST['geetest_lot_number']) ? trim(strval($_POST['geetest_lot_number'])) : '';
            $captchaOutput = isset($_POST['geetest_captcha_output']) ? trim(strval($_POST['geetest_captcha_output'])) : '';
            $passToken = isset($_POST['geetest_pass_token']) ? trim(strval($_POST['geetest_pass_token'])) : '';

            if ($lotNumber === '' || $captchaOutput === '' || $passToken === '') {
                throw new \Typecho\Common\Exception(_t('请先完成人机验证再提交评论'));
            }

            $signToken = hash_hmac('sha256', $lotNumber, $captchaKey);
            $query = http_build_query([
                'lot_number'     => $lotNumber,
                'captcha_output' => $captchaOutput,
                'pass_token'     => $passToken,
                'sign_token'     => $signToken,
            ]);

            $result = false;
            if (function_exists('curl_init')) {
                $ch = curl_init('https://gcaptcha4.geetest.com/validate?' . $query);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 10,
                    CURLOPT_CONNECTTIMEOUT => 5,
                ]);
                $result = curl_exec($ch);
                curl_close($ch);
            } else {
                $result = @file_get_contents('https://gcaptcha4.geetest.com/validate?' . $query);
            }

            $data = $result ? json_decode($result, true) : null;
            if (!is_array($data) || !isset($data['result']) || $data['result'] !== 'success') {
                throw new \Typecho\Common\Exception(_t('人机验证未通过或已过期，请重试'));
            }
        }
    }
}

/**
 * Extract image URLs from text (supports HTML, Markdown inline & reference-style)
 */
function extractImagesFromText($text)
{
    $images = [];

    if (empty($text)) return $images;

    // Strip Typecho Markdown prefix
    $text = preg_replace('/^<!--markdown-->\s*/', '', $text);

    // Match HTML <img> tags
    if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $text, $m)) {
        $images = array_merge($images, $m[1]);
    }

    // Match Markdown inline images: ![alt](url) or ![alt](url "title")
    if (preg_match_all('/!\[[^\]]*\]\(\s*([^\s\)]+)[^)]*\)/i', $text, $m)) {
        $images = array_merge($images, $m[1]);
    }

    // Match Markdown reference-style: ![alt][id] with [id]: url
    if (preg_match_all('/\[([^\]]+)\]:\s*(https?:\/\/[^\s]+)/i', $text, $refs)) {
        foreach ($refs[2] as $url) {
            if (preg_match('/\.(jpe?g|png|gif|webp|bmp|svg|avif)/i', $url)) {
                $images[] = $url;
            }
        }
    }

    // Match bare image URLs (支持带查询参数、markdown 列表/引用等前缀，兰空图床等图床直链可直接调用)
    if (preg_match_all('/(?:^|\n)[\s>*\-]*(https?:\/\/[^\s]+\.(?:jpe?g|png|gif|webp|avif)(?:\?[^\s]*)?)/im', $text, $m)) {
        $images = array_merge($images, $m[1]);
    }

    // Remove duplicates while preserving order
    return array_values(array_unique($images));
}

/**
 * Get attachment image URLs for a post cid
 */
function getAttachmentImages($cid)
{
    $images = [];
    try {
        $db = \Typecho\Db::get();
        $attachments = $db->fetchAll(
            $db->select('table.contents.text')
                ->from('table.contents')
                ->where('table.contents.parent = ?', $cid)
                ->where('table.contents.type = ?', 'attachment')
                ->order('table.contents.order', \Typecho\Db::SORT_ASC)
        );
        $siteUrl = rtrim(Helper::options()->siteUrl, '/');
        foreach ($attachments as $att) {
            $text = $att['text'] ?? '';
            $data = @unserialize($text);
            if (is_array($data) && !empty($data['path'])) {
                $ext = strtolower(pathinfo($data['path'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','avif','svg'])) {
                    $path = ltrim(strval($data['path']), '/');
                    // 兼容部分版本把 usr/uploads/ 前缀一并入库的情况，避免出现双重前缀
                    if (strpos($path, 'usr/uploads/') === 0) {
                        $path = substr($path, strlen('usr/uploads/'));
                    }
                    $images[] = $siteUrl . '/usr/uploads/' . $path;
                }
            }
        }
    } catch (\Exception $e) {
        // ignore
    }
    return $images;
}

/**
 * Get the thumbnail URL from post
 */
function getThumb($widget)
{
    $options = Helper::options();
    $thumbField = $options->thumbField ?? 'thumb';
    $strategy = strval($options->thumbStrategy ?? 'smart');

    // 1. Try custom field
    if (isset($widget->fields->{$thumbField}) && !empty($widget->fields->{$thumbField})) {
        return $widget->fields->{$thumbField};
    }

    // 2. Try to extract first image from content text
    $images = extractImagesFromText($widget->text);
    if (!empty($images[0])) {
        return $images[0];
    }

    // 3. Try first attachment image
    // 图床直链优先（如全站使用兰空图床等外链图床）：跳过附件查询，
    // 每篇无图文章节省一次数据库查询
    if ($strategy !== 'direct') {
        $attImages = getAttachmentImages($widget->cid);
        if (!empty($attImages[0])) {
            return $attImages[0];
        }
    }

    // 4. Default thumb
    return $options->themeUrl . '/assets/images/thumb.jpg';
}

/**
 * Get all images from post content
 */
function getPostImages($widget)
{
    // First try text extraction
    $images = extractImagesFromText($widget->text);

    // If no images found in text, try attachments
    // 图床直链优先（如全站使用兰空图床等外链图床）：跳过附件查询
    if (empty($images)
        && strval(Helper::options()->thumbStrategy ?? 'smart') !== 'direct') {
        $images = getAttachmentImages($widget->cid);
    }

    return $images;
}

/**
 * Build proper post permalink from raw DB row
 */
function buildPostPermalink($row)
{
    $options = Helper::options();
    // Use Typecho's routing to build URL with cid
    $params = [
        'cid'      => $row['cid'],
        'slug'     => $row['slug'] ?? '',
        'category' => '',
        'year'     => date('Y', $row['created']),
        'month'    => date('m', $row['created']),
        'day'      => date('d', $row['created']),
    ];

    try {
        return \Typecho\Router::url('post', $params, $options->index);
    } catch (\Exception $e) {
        // Fallback: direct archive URL
        return \Typecho\Common::url('/archives/' . $row['cid'] . '/', $options->index);
    }
}

/**
 * SVG icon helper - inline Lucide icons with class for consistent sizing
 */
function lwIcon($name, $class = 'lw-icon')
{
    $attr = 'xmlns="http://www.w3.org/2000/svg" class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
    $icons = [
        'clock'         => '<svg ' . $attr . '><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'eye'           => '<svg ' . $attr . '><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
        'folder'        => '<svg ' . $attr . '><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>',
        'download'      => '<svg ' . $attr . '><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
        'search'        => '<svg ' . $attr . '><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'user'          => '<svg ' . $attr . '><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'menu'          => '<svg ' . $attr . '><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'x'             => '<svg ' . $attr . '><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'chevron-left'  => '<svg ' . $attr . '><polyline points="15 18 9 12 15 6"/></svg>',
        'chevron-right' => '<svg ' . $attr . '><polyline points="9 18 15 12 9 6"/></svg>',
        'arrow-left'    => '<svg ' . $attr . '><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>',
        'arrow-right'   => '<svg ' . $attr . '><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'home'          => '<svg ' . $attr . '><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'tag'           => '<svg ' . $attr . '><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
        'calendar'      => '<svg ' . $attr . '><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'arrow-up'      => '<svg ' . $attr . '><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
        'github'        => '<svg ' . $attr . '><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>',
        'twitter'       => '<svg ' . $attr . '><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>',
        'bilibili'      => '<svg ' . $attr . '><rect x="2.5" y="7" width="19" height="14" rx="3"/><path d="m8 3.5 4 3.5 4-3.5"/><path d="M9 12h.01M15 12h.01"/></svg>',
        'youtube'       => '<svg ' . $attr . '><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>',
        'mail'          => '<svg ' . $attr . '><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'instagram'     => '<svg ' . $attr . '><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'telegram'      => '<svg ' . $attr . '><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>',
    ];
    return $icons[$name] ?? '';
}

/**
 * 获取评论头像（Gravatar）
 */
function getCommentAvatar($mail, $author = '', $size = 50) {
    $hash = md5(strtolower(trim($mail)));
    $default = 'mp';
    return 'https://www.gravatar.cn/avatar/' . $hash . '?s=' . $size . '&d=' . $default . '&r=g';
}

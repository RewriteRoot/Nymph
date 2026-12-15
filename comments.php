<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function threadedComments($comments, $options) {
    static $parentAuthors = array();

    $commentClass = '';
    if ($comments->authorId) {
        if ($comments->authorId == $comments->ownerId) {
            $commentClass .= ' lw-comment-by-author';
        } else {
            $commentClass .= ' lw-comment-by-user';
        }
    }
    $commentLevel = $comments->levels;

    $replyInfo = '';
    if ($comments->parent > 0) {
        if (!isset($parentAuthors[$comments->parent])) {
            $db = \Typecho\Db::get();
            $parentComment = $db->fetchRow($db->select()->from('table.comments')->where('coid = ?', $comments->parent)->limit(1));
            if ($parentComment) {
                $parentAuthors[$comments->parent] = $parentComment['author'];
            }
        }
        if (isset($parentAuthors[$comments->parent])) {
            $replyInfo = '<span class="lw-comment-reply-info">回复 @' . htmlspecialchars($parentAuthors[$comments->parent]) . '</span>';
        }
    }
?>
    <div id="comment-<?php echo $comments->coid; ?>" class="lw-comment-item<?php echo $commentClass; ?>" data-level="<?php echo $commentLevel; ?>" data-parent="<?php echo $comments->parent ?: '0'; ?>">
        <div class="lw-comment-avatar">
            <img src="<?php echo getCommentAvatar($comments->mail, $comments->author, 50); ?>" alt="<?php echo htmlspecialchars($comments->author); ?>" loading="lazy">
        </div>
        <div class="lw-comment-content">
            <div class="lw-comment-header">
                <div class="lw-comment-author-info">
                    <?php if ($comments->url): ?>
                        <a href="<?php echo htmlspecialchars($comments->url); ?>" target="_blank" rel="nofollow" class="lw-comment-author"><?php echo htmlspecialchars($comments->author); ?></a>
                    <?php else: ?>
                        <span class="lw-comment-author"><?php echo htmlspecialchars($comments->author); ?></span>
                    <?php endif; ?>
                    <?php if ($comments->authorId == $comments->ownerId): ?>
                        <span class="lw-comment-badge">博主</span>
                    <?php endif; ?>
                    <?php echo $replyInfo; ?>
                    <?php
                    if ($comments->status == 'pending') {
                        $user = \Typecho\Widget::widget('Widget\User');
                        if ($user->hasLogin() && $user->pass('administrator')) {
                            echo '<span class="lw-comment-badge lw-comment-badge-pending">待审核</span>';
                        }
                    }
                    ?>
                </div>
                <span class="lw-comment-time"><?php $comments->date('Y-m-d H:i'); ?></span>
            </div>
            <div class="lw-comment-text"><?php $comments->content(); ?></div>
            <div class="lw-comment-actions">
                <a href="#lw-comment-form" class="lw-comment-reply-link" data-coid="<?php echo $comments->coid; ?>" data-author="<?php echo htmlspecialchars($comments->author); ?>">回复</a>
            </div>
        </div>
    </div>
<?php if ($comments->children) { ?>
    <div class="lw-comment-children">
        <?php $comments->threadedComments($options, 'threadedComments'); ?>
    </div>
<?php } ?>
<?php }
?>

<style>
/* ---- 评论区（圆角卡片式） ---- */
.lw-comments-section{margin-top:48px;padding-top:4px}
.lw-comments-title{font-size:1rem;font-weight:700;color:var(--lw-foreground);display:flex;align-items:baseline;gap:8px;margin:0 0 20px;padding-bottom:12px;border-bottom:1px solid var(--lw-border)}
.lw-comment-count{font-size:.8125rem;font-weight:400;color:var(--lw-muted)}

/* 表单卡片：评论 + 个人信息合并为一卡 */
.lw-comment-form-wrapper{background:var(--lw-card);border:1px solid var(--lw-border);border-radius:var(--lw-radius);padding:16px;margin-bottom:12px}
.lw-comment-form-wrapper h4{font-size:.875rem;font-weight:600;color:var(--lw-foreground);margin:0 0 10px}
.lw-comment-form-wrapper textarea{width:100%;min-height:88px;padding:2px;border:none;border-radius:var(--lw-radius);background:transparent;color:var(--lw-foreground);font-size:.875rem;line-height:1.7;resize:vertical;font-family:inherit;box-sizing:border-box;transition:none}
.lw-comment-form-wrapper textarea:focus{outline:none;box-shadow:none}
.lw-form-row{display:flex;gap:8px;padding:10px 0 0;border-top:1px solid var(--lw-border)}
.lw-form-row input{flex:1;min-width:0;height:36px;padding:0 12px;border:none;border-radius:var(--lw-radius);background:var(--lw-bg);color:var(--lw-foreground);font-size:.875rem;font-family:inherit;box-sizing:border-box;transition:background .2s}
.lw-form-row input:focus{outline:none;background:rgba(0,0,0,.04)}
.lw-btn-submit{height:36px;padding:0 20px;background:var(--lw-primary);color:#fff;border:none;border-radius:var(--lw-radius);font-size:.8125rem;font-weight:600;cursor:pointer;flex-shrink:0;transition:background .2s}
.lw-btn-submit:hover{background:var(--lw-primary-hover)}
.lw-btn-cancel{height:36px;padding:0 14px;background:transparent;color:var(--lw-muted);border:1px solid var(--lw-border);border-radius:var(--lw-radius);font-size:.8125rem;font-weight:500;cursor:pointer;flex-shrink:0;transition:color .2s,border-color .2s}
.lw-btn-cancel:hover{color:var(--lw-primary);border-color:var(--lw-primary)}

/* 评论卡片 */
.lw-comment-list{list-style:none;padding:0;margin:0 0 24px}
.lw-comment-item{display:flex;gap:12px;padding:14px;background:var(--lw-card);border:1px solid var(--lw-border);border-radius:var(--lw-radius);margin-bottom:10px}
.lw-comment-avatar{flex-shrink:0;width:36px;height:36px;border-radius:7px;overflow:hidden;background:var(--lw-border)}
.lw-comment-avatar img{width:100%;height:100%;object-fit:cover;display:block}
.lw-comment-content{flex:1;min-width:0}
.lw-comment-header{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;flex-wrap:wrap}
.lw-comment-author-info{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.lw-comment-author{font-size:.875rem;font-weight:600;color:var(--lw-foreground)}
a.lw-comment-author{color:var(--lw-foreground);text-decoration:none;transition:color .2s}
a.lw-comment-author:hover{color:var(--lw-primary)}
.lw-comment-badge{background:var(--lw-primary);color:#fff;padding:1px 6px;border-radius:3px;font-size:10px;font-weight:500;letter-spacing:.04em}
.lw-comment-badge-pending{background:var(--lw-muted)}
.lw-comment-reply-info{font-size:12px;color:var(--lw-muted)}
.lw-comment-time{font-size:12px;color:var(--lw-muted);white-space:nowrap}
.lw-comment-text{font-size:.875rem;line-height:1.75;color:var(--lw-foreground);word-wrap:break-word}
.lw-comment-text p{margin-bottom:6px}
.lw-comment-text p:last-child{margin-bottom:0}
.lw-comment-text a{color:var(--lw-foreground);text-decoration:underline;text-underline-offset:2px;transition:color .2s}
.lw-comment-text a:hover{color:var(--lw-primary)}
.lw-comment-text pre{background:var(--lw-bg);border:1px solid var(--lw-border);border-radius:var(--lw-radius);padding:12px;overflow-x:auto;margin:10px 0}
.lw-comment-text code{background:rgba(0,0,0,.06);color:var(--lw-foreground);padding:1px 5px;border-radius:3px;font-size:.8125rem}
.lw-comment-text blockquote{border-left:2px solid var(--lw-primary);padding-left:12px;margin:10px 0;color:var(--lw-muted)}

/* 子评论卡片：纯缩进 */
.lw-comment-children{margin-left:24px}
.lw-comment-children .lw-comment-item{padding:12px}
.lw-comment-children .lw-comment-avatar{width:30px;height:30px}
.lw-comment-children .lw-comment-text{font-size:.8125rem}
.lw-comment-children .lw-comment-time{font-size:11px}
.lw-comment-children .lw-comment-children{margin-left:16px}

/* 操作 */
.lw-comment-actions{margin-top:6px}
.lw-comment-reply-link{display:inline-block;font-size:12px;color:var(--lw-muted);text-decoration:none;cursor:pointer;transition:color .2s}
.lw-comment-reply-link:hover{color:var(--lw-primary)}

/* 无评论 / 分页 */
.lw-no-comments{margin-bottom:24px;padding:32px;text-align:center;color:var(--lw-muted);font-size:.875rem;background:var(--lw-card);border:1px dashed var(--lw-border);border-radius:var(--lw-radius)}
.lw-pagination{display:flex;justify-content:center;gap:6px;margin-top:16px;flex-wrap:wrap}
.lw-pagination a,.lw-pagination span{padding:4px 10px;border-radius:var(--lw-radius);font-size:13px;color:var(--lw-muted);text-decoration:none;border:1px solid var(--lw-border);transition:all .2s}
.lw-pagination a:hover{color:var(--lw-primary);border-color:var(--lw-primary)}
.lw-pagination .current{background:var(--lw-primary);color:#fff;border-color:var(--lw-primary)}

@media(max-width:768px){
  .lw-form-row{flex-direction:column}
  .lw-form-row input{height:38px}
  .lw-btn-submit,.lw-btn-cancel{height:38px}
  .lw-comment-children{margin-left:14px}
}
</style>

<!-- 评论区 -->
<div class="lw-comments-section" id="comments">
    <h3 class="lw-comments-title">
        评论
        <span class="lw-comment-count"><?php $this->commentsNum('0', '%d'); ?></span>
    </h3>

    <?php if ($this->allow('comment')): ?>
    <div class="lw-comment-form-wrapper" id="respond-post-<?php $this->cid(); ?>">
        <h4>发表评论</h4>
        <form id="lw-comment-form" method="post" action="<?php $this->commentUrl(); ?>">
            <input type="hidden" name="parent" id="lw-comment-parent" value="0">
            <input type="hidden" name="cid" value="<?php echo $this->cid; ?>">
            <?php $this->securityToken(); ?>
            <div class="lw-form-group">
                <textarea id="lw-comment-textarea" name="text" placeholder="说点什么吧..." required></textarea>
            </div>
            <div class="lw-form-row">
                <input type="text" name="author" placeholder="昵称" value="<?php $this->remember('author'); ?>" required>
                <input type="email" name="mail" placeholder="邮箱" value="<?php $this->remember('mail'); ?>" required>
                <input type="url" name="url" placeholder="网站" value="<?php $this->remember('url'); ?>">
                <button type="button" id="lw-cancel-reply" class="lw-btn-cancel" style="display:none;">取消回复</button>
                <button type="submit" class="lw-btn-submit">提交评论</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <script>
    // 首次整页加载时本脚本位于评论列表标记之前，需等 DOMContentLoaded 才能取到回复链接；
    // PJAX 换页后 lwRunScripts 重建脚本执行时列表已就绪且 readyState 非 loading，立即绑定
    (function() {
        function lwBindReply() {
            var replyLinks = document.querySelectorAll('.lw-comment-reply-link');
            var parentInput = document.getElementById('lw-comment-parent');
            var commentTextarea = document.getElementById('lw-comment-textarea');
            var cancelReply = document.getElementById('lw-cancel-reply');
            var lastPrefix = '';
            // 评论功能已关闭时表单不存在：隐藏回复入口，避免点击后空引用报错
            if (!parentInput || !commentTextarea) {
                replyLinks.forEach(function(link) { link.style.display = 'none'; });
                return;
            }
        replyLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                var coid = this.getAttribute('data-coid');
                var author = this.getAttribute('data-author');
                parentInput.value = coid;
                if (cancelReply) cancelReply.style.display = 'inline-block';
                // 换回复对象时先移除上一个 @ 前缀，避免嵌套回复时前缀堆积
                if (lastPrefix && commentTextarea.value.indexOf(lastPrefix) === 0) {
                    commentTextarea.value = commentTextarea.value.slice(lastPrefix.length);
                }
                lastPrefix = '@' + author + ' ';
                if (commentTextarea.value.indexOf(lastPrefix) !== 0) {
                    commentTextarea.value = lastPrefix + commentTextarea.value;
                }
                var commentForm = document.getElementById('lw-comment-form');
                if (commentForm) {
                    commentForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    commentTextarea.focus();
                }
                var target = document.getElementById('comment-' + coid);
                if (target) {
                    target.style.backgroundColor = 'rgba(0,0,0,0.08)';
                    setTimeout(function() { target.style.backgroundColor = ''; }, 2000);
                }
            });
        });
        if (cancelReply) {
            cancelReply.addEventListener('click', function() {
                parentInput.value = '0';
                // 只移除 @ 前缀，保留用户已输入的正文
                if (lastPrefix && commentTextarea.value.indexOf(lastPrefix) === 0) {
                    commentTextarea.value = commentTextarea.value.slice(lastPrefix.length);
                }
                lastPrefix = '';
                this.style.display = 'none';
            });
        }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', lwBindReply);
        } else {
            lwBindReply();
        }
    })();
    </script>

    <?php $this->comments('pageSize=0&status=approved&parentId=0')->to($comments); ?>

    <?php if ($comments->have()): ?>
    <div class="lw-comment-list">
        <?php $comments->listComments('threadedComments', array(
            'before'        => '',
            'after'         => '',
            'beforeAuthor'  => '',
            'afterAuthor'   => '',
            'dateFormat'    => 'Y-m-d H:i',
            'wordLimit'     => 0,
            'avatarSize'    => 50,
            'defaultAvatar' => NULL
        )); ?>
    </div>
    <?php $comments->pageNav('&laquo;', '&raquo;', 3, '...', array(
        'wrapTag'      => 'div',
        'wrapClass'    => 'lw-pagination',
        'itemTag'      => '',
        'textTag'      => 'span',
        'aClass'       => '',
        'currentClass' => 'current',
        'prevClass'    => '',
        'nextClass'    => ''
    )); ?>
    <?php else: ?>
    <div class="lw-no-comments">
        <p>还没有评论，快来抢沙发吧！</p>
    </div>
    <?php endif; ?>
</div>

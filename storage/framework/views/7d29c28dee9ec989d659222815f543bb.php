

<?php $__env->startSection('content'); ?>
<div class="msg-container">

  
  <div class="msg-header">
    <div class="msg-header-icon">
      <i class="bi bi-chat-left-dots"></i>
    </div>
    <span class="msg-header-title">Mes messages</span>
  </div>

  
  <div class="msg-tabs" id="conversationTabs">
    <a id="articles-tab"
       class="msg-tab <?php if($activeTab === 'article'): ?> active <?php endif; ?>"
       href="<?php echo e(route('messages.index', ['tab' => 'article'])); ?>">
      Articles
    </a>
    <a id="echanges-tab"
       class="msg-tab <?php if($activeTab === 'echange'): ?> active <?php endif; ?>"
       href="<?php echo e(route('messages.index', ['tab' => 'echange'])); ?>">
      Échanges &amp; Dons
    </a>
  </div>

  
  <div class="msg-swipe-wrap" id="conversationTabContent">
    <div class="msg-swipe-inner">

      
      <div class="msg-pane" id="articles">
        <?php $__empty_1 = true; $__currentLoopData = $articleConversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php if($conv->item): ?>
            <a href="<?php echo e(route('messages.show_conversation', $conv->id)); ?>"
               class="conv-item <?php if($conv->unread_count > 0): ?> unread <?php endif; ?>">

              <div class="conv-avatar-wrap">
                <img src="<?php echo e($conv->item->photos->first()?->url ?? asset('images/default.png')); ?>"
                     class="conv-avatar" alt="">
                <?php if($conv->unread_count > 0): ?>
                  <span class="conv-badge"><?php echo e($conv->unread_count); ?></span>
                <?php endif; ?>
                <span class="conv-status-dot <?php echo e($conv->interlocutor->is_online ? 'online' : 'offline'); ?>"></span>
              </div>

              <div class="conv-body">
                <div class="conv-row">
                  <span class="conv-title <?php if($conv->unread_count > 0): ?> bold <?php endif; ?>">
                    <i class="bi bi-tags-fill text-success" style="font-size:11px"></i>
                    <?php echo e($conv->item->name); ?>

                  </span>
                  <span class="conv-time"><?php echo e($conv->latest_message?->created_at->diffForHumans()); ?></span>
                </div>
                <div class="conv-row">
                  <span class="conv-interlocutor"><?php echo e($conv->interlocutor->name); ?></span>
                  <span class="conv-online">
                    <span class="dot <?php echo e($conv->interlocutor->is_online ? 'dot-green' : 'dot-gray'); ?>"></span>
                    <?php if($conv->interlocutor->is_online): ?>
                      En ligne
                    <?php else: ?>
                      <?php echo e($conv->interlocutor->last_seen?->diffForHumans() ?? 'Hors-ligne'); ?>

                    <?php endif; ?>
                  </span>
                </div>
                <p class="conv-preview <?php if($conv->unread_count > 0): ?> unread-text <?php endif; ?>">
                  <?php echo e(Str::limit($conv->latest_message?->content ?? 'Aucun message…', 55)); ?>

                </p>
              </div>
            </a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <div class="conv-empty">
            <i class="bi bi-inbox"></i>
            <p>Aucune conversation d'article</p>
          </div>
        <?php endif; ?>
      </div>

      
      <div class="msg-pane" id="echanges">
        <?php $__empty_1 = true; $__currentLoopData = $exchangeDonConversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php if($conv->item): ?>
            <?php
              $route = $conv->item_type === 'donation'
                ? 'messages.show_donation'
                : 'messages.show_exchange_conversation';
            ?>
            <a href="<?php echo e(route($route, $conv->id)); ?>"
               class="conv-item <?php if($conv->unread_count > 0): ?> unread <?php endif; ?>">

              <div class="conv-avatar-wrap">
                <img src="<?php echo e($conv->item->photos->first()?->url ?? asset('images/default.png')); ?>"
                     class="conv-avatar" alt="">
                <?php if($conv->unread_count > 0): ?>
                  <span class="conv-badge"><?php echo e($conv->unread_count); ?></span>
                <?php endif; ?>
                <span class="conv-status-dot <?php echo e($conv->interlocutor->is_online ? 'online' : 'offline'); ?>"></span>
              </div>

              <div class="conv-body">
                <div class="conv-row">
                  <span class="conv-title <?php if($conv->unread_count > 0): ?> bold <?php endif; ?>">
                    <?php if($conv->item_type === 'donation'): ?>
                      <i class="bi bi-gift-fill text-danger" style="font-size:11px"></i>
                    <?php else: ?>
                      <i class="bi bi-arrow-repeat text-warning" style="font-size:11px"></i>
                    <?php endif; ?>
                    <?php echo e($conv->item->name); ?>

                  </span>
                  <span class="conv-time"><?php echo e($conv->latest_message?->created_at->diffForHumans()); ?></span>
                </div>
                <div class="conv-row">
                  <span class="conv-interlocutor"><?php echo e($conv->interlocutor->name); ?></span>
                  <span class="conv-online">
                    <span class="dot <?php echo e($conv->interlocutor->is_online ? 'dot-green' : 'dot-gray'); ?>"></span>
                    <?php if($conv->interlocutor->is_online): ?>
                      En ligne
                    <?php else: ?>
                      <?php echo e($conv->interlocutor->last_seen?->diffForHumans() ?? ''); ?>

                    <?php endif; ?>
                  </span>
                </div>
                <p class="conv-preview <?php if($conv->unread_count > 0): ?> unread-text <?php endif; ?>">
                  <?php echo e(Str::limit($conv->latest_message?->content ?? '…', 55)); ?>

                </p>
              </div>
            </a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <div class="conv-empty">
            <i class="bi bi-gift"></i>
            <p>Aucune conversation Échange ou Don</p>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
:root {
  --primary: #4f46e5;
  --primary-soft: rgba(79,70,229,0.07);
  --danger: #e24b4a;
  --success: #1d9e75;
  --muted: #888780;
}

/* ── Container ── */
.msg-container {
  max-width: 680px;
  margin: 0 auto;
  background: var(--card-bg) !important;
  color: var(--text-primary) !important;
  border: 1px solid var(--border-color);
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 2px 20px rgba(0,0,0,0.07);
}

[data-theme="dark"] .msg-container {
  box-shadow: 0 2px 24px rgba(0,0,0,0.35);
}

/* ── Header ── */
.msg-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 16px;
  background: var(--card-bg) !important;
  border-bottom: 1px solid var(--border-color);
}

.msg-header-icon {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background: rgba(79,70,229,0.10);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--primary);
  font-size: 15px;
}

[data-theme="dark"] .msg-header-icon {
  background: rgba(129,140,248,0.16);
  color: var(--primary-indigo);
}

.msg-header-title {
  font-size: 16px;
  font-weight: 600;
  color: var(--text-primary) !important;
}

/* ── Tabs ── */
.msg-tabs {
  display: flex;
  border-bottom: 1px solid var(--border-color);
  background: var(--bg-secondary) !important;
}

.msg-tab {
  flex: 1;
  padding: 12px 0;
  text-align: center;
  font-size: 13px;
  font-weight: 600;
  color: var(--text-secondary) !important;
  text-decoration: none;
  border-bottom: 2px solid transparent;
  transition: color 0.2s, border-color 0.2s, background-color .2s;
}

.msg-tab.active {
  color: var(--primary-indigo) !important;
  border-bottom-color: var(--primary-indigo);
  background: var(--card-bg) !important;
}

/* ── Swipe ── */
.msg-swipe-wrap {
  overflow: hidden;
  background: var(--card-bg) !important;
}

.msg-swipe-inner {
  display: flex;
  transition: transform 0.3s ease;
}

.msg-pane {
  flex: 0 0 100%;
  min-width: 100%;
  background: var(--card-bg) !important;
}

/* ── Conversation item ── */
.conv-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  text-decoration: none;
  border-bottom: 1px solid var(--border-color);
  transition: background 0.15s;
  position: relative;
  background: var(--card-bg) !important;
  color: var(--text-primary) !important;
}

.conv-item:hover {
  background: var(--bg-secondary) !important;
}

.conv-item.unread {
  border-left: 3px solid var(--danger);
  background: rgba(226,75,74,0.04) !important;
}

.conv-item.unread:hover {
  background: rgba(226,75,74,0.08) !important;
}

/* ── Avatar ── */
.conv-avatar-wrap {
  position: relative;
  flex-shrink: 0;
}

.conv-avatar {
  width: 54px;
  height: 54px;
  border-radius: 50%;
  object-fit: cover;
  border: 1px solid var(--border-color);
  display: block;
  background: var(--bg-secondary);
}

.conv-badge {
  position: absolute;
  top: -2px;
  right: -2px;
  background: var(--danger);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  min-width: 18px;
  height: 18px;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 4px;
  border: 2px solid var(--card-bg);
  animation: pulse-badge 2s infinite;
}

@keyframes pulse-badge {
  0%,100% { box-shadow: 0 0 0 0 rgba(226,75,74,0.4); }
  70% { box-shadow: 0 0 0 6px rgba(226,75,74,0); }
}

.conv-status-dot {
  position: absolute;
  bottom: 1px;
  right: 1px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  border: 2px solid var(--card-bg);
}

.conv-status-dot.online {
  background: var(--success);
}

.conv-status-dot.offline {
  background: var(--text-secondary);
}

/* ── Body ── */
.conv-body {
  flex: 1;
  min-width: 0;
}

.conv-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 3px;
  gap: 8px;
}

.conv-title {
  font-size: 13px;
  font-weight: 500;
  color: var(--text-primary) !important;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  display: flex;
  align-items: center;
  gap: 4px;
}

.conv-title.bold {
  font-weight: 700;
}

.conv-time {
  font-size: 11px;
  color: var(--text-secondary) !important;
  flex-shrink: 0;
}

.conv-interlocutor {
  font-size: 12px;
  font-weight: 700;
  color: var(--primary-indigo) !important;
}

.conv-online {
  font-size: 11px;
  color: var(--text-secondary) !important;
  display: flex;
  align-items: center;
  gap: 3px;
  flex-shrink: 0;
}

.dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  display: inline-block;
}

.dot-green {
  background: var(--success);
}

.dot-gray {
  background: var(--text-secondary);
}

.conv-preview {
  font-size: 12px;
  color: var(--text-secondary) !important;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin: 0;
}

.conv-preview.unread-text {
  color: var(--text-primary) !important;
  font-weight: 600;
}

/* ── Empty state ── */
.conv-empty {
  padding: 48px 16px;
  text-align: center;
  color: var(--text-secondary) !important;
  font-size: 14px;
  background: var(--card-bg) !important;
}

.conv-empty i {
  font-size: 32px;
  display: block;
  margin-bottom: 10px;
}

/* ── Dark mode sécurité ── */
[data-theme="dark"] .msg-container,
[data-theme="dark"] .msg-header,
[data-theme="dark"] .msg-tabs,
[data-theme="dark"] .msg-swipe-wrap,
[data-theme="dark"] .msg-pane,
[data-theme="dark"] .conv-item,
[data-theme="dark"] .conv-empty {
  background-color: var(--card-bg) !important;
  color: var(--text-primary) !important;
  border-color: var(--border-color) !important;
}

[data-theme="dark"] .msg-tab.active {
  background-color: #263449 !important;
}

[data-theme="dark"] .conv-item:hover {
  background-color: #263449 !important;
}

/* ── Mobile ── */
@media (max-width: 576px) {
  .msg-container {
    border-radius: 0;
    box-shadow: none;
    border-left: none;
    border-right: none;
  }

  .msg-tab {
    font-size: 12px;
    padding: 11px 0;
  }

  .conv-avatar {
    width: 48px;
    height: 48px;
  }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const inner   = document.querySelector('.msg-swipe-inner');
  const panes   = [...document.querySelectorAll('.msg-pane')];
  const tabLinks = [...document.querySelectorAll('.msg-tab')];
  let activeIdx = <?php echo e($activeTab === 'article' ? 0 : 1); ?>;
  let startX;

  function goTo(idx, animate = true) {
    activeIdx = idx;
    inner.style.transition = animate ? 'transform 0.3s ease' : 'none';
    inner.style.transform  = `translateX(-${activeIdx * 100}%)`;
    tabLinks.forEach((t, i) => t.classList.toggle('active', i === activeIdx));
    const newUrl = activeIdx === 0
      ? "<?php echo e(route('messages.index', ['tab' => 'article'])); ?>"
      : "<?php echo e(route('messages.index', ['tab' => 'echange'])); ?>";
    window.history.replaceState({}, '', newUrl);
  }

  goTo(activeIdx, false);

  tabLinks.forEach((tab, i) => {
    tab.addEventListener('click', e => { e.preventDefault(); goTo(i); });
  });

  inner.addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
  inner.addEventListener('touchmove',  e => {
    if (startX === undefined) return;
    const dx = e.touches[0].clientX - startX;
    const base = -activeIdx * 100;
    const shift = (dx / inner.parentElement.offsetWidth) * 100;
    const clamped = Math.max(-(panes.length - 1) * 100, Math.min(0, base + shift));
    inner.style.transition = 'none';
    inner.style.transform  = `translateX(${clamped}%)`;
  });
  inner.addEventListener('touchend', e => {
    const dx = e.changedTouches[0].clientX - startX;
    startX = undefined;
    if (dx < -50 && activeIdx < panes.length - 1) goTo(activeIdx + 1);
    else if (dx > 50 && activeIdx > 0) goTo(activeIdx - 1);
    else goTo(activeIdx);
  });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/conversation_index.blade.php ENDPATH**/ ?>
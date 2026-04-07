<?php if (!empty($flash)): ?>
    <?php
    $flashType = $flash['type'] ?? 'success';
    $isError = $flashType === 'error';
    $containerClass = $isError
        ? 'border-rose-500/30 bg-rose-500/10 text-rose-100'
        : 'border-emerald-500/30 bg-emerald-500/10 text-emerald-100';
    ?>
    <div class="rounded-2xl border px-4 py-3 text-sm <?= $containerClass ?>">
        <?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

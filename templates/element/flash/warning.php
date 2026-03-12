<?php
/**
 * @var \App\View\AppView $this
 * @var array $params
 * @var string $message
 */
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>
<div class="flash-notification flash-warning" onclick="dismissFlash(this)" style="animation: slideInDown 0.5s ease, fadeOut 0.5s ease 5.5s forwards;">
    <div style="display: flex; align-items: center; gap: 1rem;">
        <span class="icon is-large" style="font-size: 2em;">
            ⚠️
        </span>
        <div style="flex: 1;">
            <p class="has-text-weight-bold" style="font-size: 1.2em; margin-bottom: 0.2rem;"><?= $message ?></p>
        </div>
        <button class="delete is-medium" onclick="dismissFlash(this.parentElement.parentElement); event.stopPropagation();" style="background: rgba(255,255,255,0.3);"></button>
    </div>
</div>

<script>
function dismissFlash(element) {
    element.style.animation = 'fadeOut 0.3s ease forwards';
    setTimeout(() => element.remove(), 300);
}

setTimeout(() => {
    const flash = document.querySelector('.flash-warning');
    if (flash) dismissFlash(flash);
}, 6000);
</script>

<?php
$session = $this->request->getSession();
$selectedUser = $session->read('selected_user');
?>

<div id="user-selector" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
    <?php if ($selectedUser): ?>
        <!-- Show selected user with change button -->
        <div class="box" style="padding: 0.75rem 1rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="icon has-text-white is-size-4">
                    <?= $selectedUser['name'] === 'Hana' ? '🌸' : ($selectedUser['name'] === 'Han' ? '⚡' : ($selectedUser['name'] === 'Mummy' ? '👩' : '👨')) ?>
                </span>
                <span class="has-text-white has-text-weight-bold">
                    <?= h($selectedUser['name']) ?>
                </span>
                <button class="button is-small is-light is-rounded" onclick="toggleUserDrawer()" style="margin-left: 0.5rem;">
                    Change
                </button>
            </div>
        </div>
    <?php else: ?>
        <!-- Show user selection drawer -->
        <div id="user-drawer" class="box" style="padding: 1.5rem; background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 250px;">
            <h3 class="title is-5 has-text-centered mb-4" style="color: var(--kid-purple);">
                👋 Who's Playing?
            </h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <?php foreach ($users as $user): ?>
                <a href="<?= $this->Url->build(['controller' => 'Quizzes', 'action' => 'selectUser', $user->id]) ?>" 
                   class="button is-fullwidth is-primary is-medium" 
                   style="justify-content: start; font-size: 1.1em; padding: 1.2rem;">
                    <span class="icon is-medium" style="margin-right: 0.5rem;">
                        <?= $user->name === 'Hana' ? '🌸' : ($user->name === 'Han' ? '⚡' : ($user->name === 'Mummy' ? '👩' : '👨')) ?>
                    </span>
                    <?= h($user->name) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- User drawer overlay (shown when changing user) -->
<div id="user-drawer-overlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;" onclick="toggleUserDrawer()"></div>

<div id="user-change-drawer" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1001; min-width: 300px;">
    <div class="box" style="padding: 1.5rem; background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
        <h3 class="title is-5 has-text-centered mb-4" style="color: var(--kid-purple);">
            👋 Switch User
        </h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <?php foreach ($users as $user): ?>
            <a href="<?= $this->Url->build(['controller' => 'Quizzes', 'action' => 'selectUser', $user->id]) ?>" 
               class="button is-fullwidth is-primary is-medium" 
               style="justify-content: start; font-size: 1.1em; padding: 1.2rem;">
                <span class="icon is-medium" style="margin-right: 0.5rem;">
                    <?= $user->name === 'Hana' ? '🌸' : ($user->name === 'Han' ? '⚡' : ($user->name === 'Mummy' ? '👩' : '👨')) ?>
                </span>
                <?= h($user->name) ?>
            </a>
            <?php endforeach; ?>
        </div>
        <button class="button is-light is-fullwidth mt-3" onclick="toggleUserDrawer()">Cancel</button>
    </div>
</div>

<script>
function toggleUserDrawer() {
    const overlay = document.getElementById('user-drawer-overlay');
    const drawer = document.getElementById('user-change-drawer');
    
    if (overlay.style.display === 'none') {
        overlay.style.display = 'block';
        drawer.style.display = 'block';
    } else {
        overlay.style.display = 'none';
        drawer.style.display = 'none';
    }
}
</script>

<div class="box">
    <div class="has-text-centered mb-3">
        <h2 class="title is-4" style="color: var(--kid-purple);">🎯 Step <?= $step ?> of 6</h2>
        <progress class="progress is-primary" value="<?= $step ?>" max="6"></progress>
    </div>
    
    <h1 class="title is-3 has-text-centered mb-4" style="color: var(--kid-orange);"><?= h($stepData['title']) ?></h1>
    
    <?= $this->Form->create(null, ['type' => 'post', 'id' => 'quiz-setup-form']) ?>
    
    <div class="columns is-multiline is-centered mt-3">
        <?php foreach ($stepData['options'] as $value => $label): ?>
        <div class="column is-half">
            <label class="button is-fullwidth option-choice" style="height: auto; padding: 1.5rem; border: 4px solid white; background: linear-gradient(135deg, #FFF9E6, #E6F7FF); cursor: pointer;">
                <input type="radio" name="<?= h($stepData['field']) ?>" value="<?= h($value) ?>" <?= ($quizConfig[$stepData['field']] ?? '') == $value ? 'checked' : '' ?> class="auto-submit-radio">
                <div class="is-size-2" style="font-weight: 700;"><?= h($label) ?></div>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="buttons is-justify-content-space-between mt-4">
        <?php if ($step > 1): ?>
            <?= $this->Html->link('← Back', ['action' => 'setup', '?' => ['step' => $step - 1]], ['class' => 'button is-light is-medium is-rounded']) ?>
        <?php else: ?>
            <?= $this->Html->link('← Home', ['action' => 'index'], ['class' => 'button is-light is-medium is-rounded']) ?>
        <?php endif; ?>
        
        <?= $this->Form->button($step == 6 ? 'Start Quiz! 🚀' : 'Next →', ['class' => 'button is-primary is-large is-rounded']) ?>
    </div>
    
    <?= $this->Form->end() ?>
</div>

<style>
    input[type="radio"] {
        display: none;
    }
    input[type="radio"]:checked + span,
    input[type="radio"]:checked ~ div {
        color: white;
    }
    label:has(input[type="radio"]:checked) {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border-color: #667eea !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('quiz-setup-form');
    const radioButtons = document.querySelectorAll('.auto-submit-radio');
    
    radioButtons.forEach(function(radio) {
        radio.addEventListener('change', function() {
            // Small delay to show the selection animation
            setTimeout(function() {
                form.submit();
            }, 300);
        });
    });
});
</script>

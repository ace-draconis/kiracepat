<div class="box">
    <progress class="progress is-primary is-large" value="<?= $progress ?>" max="100"></progress>
    
    <!-- Formula Display -->
    <div class="has-text-centered mb-3">
        <div class="notification is-info is-light" style="display: inline-block; padding: 0.6rem 1rem; border-radius: 12px; border: 2px solid #3298dc;">
            <p class="has-text-weight-normal" style="font-size: 1em; color: #2366d1; margin-bottom: 0.15rem;">
                <?= h($formulaData['category']) ?>
            </p>
            <p class="has-text-weight-bold" style="font-size: 1.6em; color: #1a5bb8; font-family: 'Fredoka One', cursive; letter-spacing: 0.05em;">
                <?= h($formulaData['formula']) ?>
            </p>
        </div>
    </div>
    
    <div class="has-text-centered has-text-grey-dark mb-3">
        <p class="title is-6">📝 Question <?= $currentPosition ?> of <?= $totalQuestions ?></p>
    </div>
    
    <div class="has-text-centered quiz-expression my-5">
        <?= h($currentQuestion->expression) ?> = ?
    </div>
    
    <?= $this->Form->create(null, ['type' => 'post']) ?>
    
    <?php if (empty($options)): ?>
        <!-- Subjective Mode: Text Input -->
        <div class="has-text-centered my-4">
            <input 
                type="number" 
                name="answer" 
                placeholder="Your answer..." 
                required 
                min="0" 
                max="99"
                class="input is-large has-text-centered"
                style="font-size: 2em !important; border-width: 3px; width: 300px; display: inline-block;"
                autofocus
            />
        </div>
        <div class="has-text-centered">
            <?= $this->Form->button('Submit Answer', [
                'class' => 'button is-primary is-large is-rounded',
                'style' => 'font-size: 1.5em; padding: 1.2rem 2.5rem;'
            ]) ?>
        </div>
    <?php else: ?>
        <!-- Objective Mode: Multiple Choice -->
        <div class="columns is-multiline is-centered mt-3">
            <?php foreach ($options as $option): ?>
            <div class="column is-half">
                <button type="submit" name="answer" value="<?= $option ?>" 
                    class="button is-fullwidth option-choice" 
                    style="font-size: 2.5em; padding: 1.8rem; height: auto; border: 4px solid white; background: linear-gradient(135deg, #FFF9E6, #E6F7FF); color: #2d3748; font-weight: 800;">
                    <?= h($option) ?>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <?= $this->Form->end() ?>
    
    <div class="has-text-centered has-text-grey mt-4 pt-3" style="border-top: 2px solid #e2e8f0;">
        <p style="font-size: 1em;">
            <span class="tag is-light is-small"><?= h(ucwords(str_replace('_', ' ', $quiz->category))) ?></span>
            <span class="tag is-light is-small"><?= h(ucfirst($quiz->formula_type)) ?> <?= h($quiz->digit) ?></span>
            <span class="tag is-light is-small"><?= h(ucfirst($quiz->difficulty)) ?></span>
        </p>
    </div>
</div>

<?php if ($quiz->timer_enabled): ?>
<div class="box has-text-centered" style="border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
    <p class="title is-2 has-text-danger" id="timer">
        <span class="icon"><i class="fas fa-stopwatch"></i></span> 3:00
    </p>
</div>

<script>
let timeLeft = 180; // 3 minutes
const timerElement = document.getElementById('timer');

const countdown = setInterval(() => {
    timeLeft--;
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    timerElement.innerHTML = '<span class="icon"><i class="fas fa-stopwatch"></i></span> ' + 
                             minutes + ':' + seconds.toString().padStart(2, '0');
    
    if (timeLeft <= 0) {
        clearInterval(countdown);
        // Auto-submit form
        document.querySelector('form').submit();
    }
}, 1000);
</script>
<?php endif; ?>

<div class="box has-text-centered">
    <h1 class="title is-3" style="color: var(--kid-purple); margin-bottom: 1em;">🎉 Awesome Job! 🎉</h1>
    
    <div class="title is-1" style="font-size: 3.5em; color: var(--kid-orange); margin: 20px 0; text-shadow: 4px 4px 0px rgba(0,0,0,0.1);">
        <?= h($score) ?> / <?= h($totalQuestions) ?>
    </div>
    
    <p class="title is-4 has-text-grey-dark" style="margin-bottom: 1em;">
        <?= number_format($percentage, 1) ?>%
    </p>
    
    <?php if ($quiz->timer_enabled): ?>
    <div class="notification is-primary is-light" style="border-radius: 15px; display: inline-block; margin: 20px 0;">
        <p class="title is-3">
            <span class="icon"><i class="fas fa-trophy"></i></span>
            <?= number_format($totalPoints) ?> Points
        </p>
        <p class="subtitle is-6 has-text-grey">
            out of <?= number_format($totalQuestions * 1000) ?> possible
        </p>
    </div>
    <?php endif; ?>
    
    <div style="font-size: 4em; margin: 30px 0;">
        <?= str_repeat('⭐', $stars) ?>
    </div>
    
    <div class="notification <?= $percentage >= 80 ? 'is-success' : ($percentage >= 60 ? 'is-warning' : 'is-danger') ?> is-light" 
         style="border-radius: 15px; margin: 40px 0;">
        <?php if ($percentage >= 90): ?>
            <p class="subtitle is-4">Outstanding! You're a math wizard! 🧙‍♂️</p>
        <?php elseif ($percentage >= 80): ?>
            <p class="subtitle is-4">Excellent work! Keep it up! 👏</p>
        <?php elseif ($percentage >= 60): ?>
            <p class="subtitle is-4">Good job! Practice makes perfect! 💪</p>
        <?php else: ?>
            <p class="subtitle is-4">Keep practicing! You can do it! 🌟</p>
        <?php endif; ?>
    </div>
    
    <div class="buttons is-centered is-justify-content-center" style="flex-wrap: wrap;">
        <?= $this->Html->link('🏠 Home', ['action' => 'index'], ['class' => 'button is-info is-medium is-rounded']) ?>
        <?= $this->Html->link('🔄 Retry Same Quiz', ['action' => 'retake', $quiz->id], ['class' => 'button is-success is-medium is-rounded']) ?>
        <?= $this->Html->link('🆕 New Quiz', ['action' => 'setup'], ['class' => 'button is-primary is-medium is-rounded']) ?>
        <?= $this->Html->link('📊 View History', ['action' => 'history'], ['class' => 'button is-light is-medium is-rounded']) ?>
    </div>
</div>

<div class="box">
    <h2 class="title is-4 mb-3">Review Your Answers</h2>
    <?php foreach ($quiz->questions as $question): ?>
        <?php
        $attempt = null;
        foreach ($attempts as $a) {
            if ($a->question_id === $question->id) {
                $attempt = $a;
                break;
            }
        }
        ?>
        <div class="notification <?= $attempt && $attempt->is_correct ? 'is-success' : 'is-danger' ?> is-light mb-2" 
             style="border-radius: 12px; padding: 1rem;">
            <div class="is-size-5 has-text-weight-bold">
                <?= h($question->expression) ?> = <?= h($question->answer) ?>
            </div>
            <?php if ($attempt): ?>
                <div class="mt-2 has-text-grey-dark is-size-6">
                    Your answer: <strong><?= h($attempt->user_answer) ?></strong>
                    <?= $attempt->is_correct ? '✅' : '❌' ?>
                    <?php if ($quiz->timer_enabled && $attempt->is_correct): ?>
                        | <strong><?= h($attempt->points_earned) ?> pts</strong>
                        <?php if ($attempt->time_taken > 0): ?>
                            (⏱️ <?= h($attempt->time_taken) ?>s)
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

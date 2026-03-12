<div class="box">
    <div class="level mb-3">
        <div class="level-left">
            <div class="level-item">
                <h1 class="title is-4" style="color: var(--kid-blue);">
                    📊 Your Progress!
                </h1>
            </div>
        </div>
        <div class="level-right">
            <div class="level-item">
                <?= $this->Html->link('← Back to Home', ['action' => 'index'], ['class' => 'button is-light is-small is-rounded']) ?>
            </div>
        </div>
    </div>
    
    <?php if (empty($histories)): ?>
        <div class="notification is-info is-light has-text-centered" style="border-radius: 15px; padding: 60px 40px;">
            <p class="title is-4">No quiz history yet!</p>
            <p class="subtitle is-5">Complete a quiz to see your results here.</p>
            <div class="mt-4">
                <?= $this->Html->link('Start First Quiz', ['action' => 'setup'], ['class' => 'button is-primary is-medium is-rounded']) ?>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($histories as $history): ?>
        <div class="box mb-2" style="background: #f7fafc; border-radius: 15px; padding: 1.2rem;">
            <div class="columns is-vcentered is-mobile">
                <div class="column">
                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.5rem;">
                        <?php if ($history->user): ?>
                        <span class="tag is-light is-small has-text-weight-bold" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <?= $history->user->name === 'Hana' ? '🌸' : ($history->user->name === 'Han' ? '⚡' : ($history->user->name === 'Mummy' ? '👩' : '👨')) ?>
                            <?= h($history->user->name) ?>
                        </span>
                        <?php endif; ?>
                        <span class="tag is-success is-small">
                            <?= h(ucwords(str_replace('_', ' ', $history->quiz->category))) ?>
                        </span>
                        <span class="tag is-primary is-small">
                            <?= $history->quiz->formula_type === 'plus' ? '+' : '-' ?><?= h($history->quiz->digit) ?>
                        </span>
                        <span class="tag is-info is-small"><?= h(ucfirst($history->quiz->difficulty)) ?></span>
                        <?php if ($history->quiz->timer_enabled): ?>
                        <span class="tag is-warning is-small">⏱️ Timer</span>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($history->total_points) && $history->total_points > 0): ?>
                    <p class="has-text-primary has-text-weight-bold mb-1" style="font-size: 1em;">
                        🏆 <?= number_format($history->total_points) ?> points
                    </p>
                    <?php endif; ?>
                    <?php if (isset($history->duration) && $history->duration > 0): ?>
                        <?php 
                        $minutes = floor($history->duration / 60);
                        $seconds = $history->duration % 60;
                        ?>
                    <p class="has-text-info has-text-weight-bold mb-1" style="font-size: 1em;">
                        ⚡ <?= $minutes > 0 ? "{$minutes} min " : "" ?><?= $seconds ?> sec
                    </p>
                    <?php endif; ?>
                    <p class="has-text-grey mt-1" style="font-size: 1em;">
                        <?= h($history->completed_at->format('M d, Y - H:i')) ?>
                    </p>
                </div>
                
                <div class="column is-narrow has-text-right">
                    <p class="title is-5 has-text-primary mb-1">
                        <?= h($history->score) ?> / <?= h($history->total_questions) ?>
                    </p>
                    <p class="is-size-6 has-text-grey-dark mb-1">
                        <?= number_format($history->percentage, 1) ?>%
                    </p>
                    
                    <p class="mb-2" style="font-size: 1.1em;">
                        <?= str_repeat('⭐', (int)($history->percentage / 20)) ?>
                    </p>
                    <?= $this->Html->link('🔄 Retake', ['action' => 'retake', $history->quiz_id], [
                        'class' => 'button is-small is-info is-rounded'
                    ]) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="notification is-primary is-light has-text-centered" style="border-radius: 15px; margin-top: 20px; padding: 1.5rem;">
            <p class="title is-5">
                Total Quizzes Completed: <strong><?= count($histories) ?></strong>
            </p>
            <?php
            $totalScore = 0;
            $totalQuestions = 0;
            foreach ($histories as $history) {
                $totalScore += $history->score;
                $totalQuestions += $history->total_questions;
            }
            $averagePercentage = $totalQuestions > 0 ? ($totalScore / $totalQuestions) * 100 : 0;
            ?>
            <p class="subtitle is-6 mt-1">
                Average Score: <strong><?= number_format($averagePercentage, 1) ?>%</strong>
            </p>
        </div>
    <?php endif; ?>
</div>

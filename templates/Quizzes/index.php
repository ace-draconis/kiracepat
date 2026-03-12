<div class="box has-text-centered">
    <h1 class="title is-1 has-text-dark" style="font-size: 2.5em; margin-bottom: 0.3em;">
        <span class="icon is-large" style="font-size: 1.2em;">🎓</span>
        Kira Cepat!
    </h1>
    <p class="subtitle is-3 has-text-grey-dark" style="font-size: 1.3em; font-weight: 600; margin-bottom: 2em;">Let's Have Fun With Math! 🚀</p>
    
    <div class="mt-5 mb-5">
        <?= $this->Html->link('🎮 Start New Quiz!', ['action' => 'setup'], ['class' => 'button is-primary is-large']) ?>
    </div>
    
    <?php if (!empty($recentQuizzes)): ?>
    <div class="mt-5 has-text-left">
        <h2 class="title is-3 has-text-dark" style="font-size: 1.6em; margin-bottom: 1em;">
            📊 Your Recent Quizzes
        </h2>
        <?php foreach ($recentQuizzes as $history): ?>
        <div class="box mb-2" style="background: linear-gradient(135deg, #FFF9E6 0%, #FFE6F0 100%); border: 3px solid white; padding: 1.2rem; border-radius: 15px;">
            <div class="columns is-mobile is-vcentered">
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
                    <p class="has-text-grey mt-1" style="font-size: 1em;"><?= h($history->completed_at->format('M d, Y H:i')) ?></p>
                </div>
                <div class="column is-narrow has-text-right">
                    <p class="title is-4" style="color: var(--kid-orange); margin-bottom: 0.3em;">
                        <?= h($history->score) ?> / <?= h($history->total_questions) ?>
                    </p>
                    <p class="is-size-7 has-text-weight-bold" style="color: #f59e0b; margin-bottom: 0.3em;">
                        <?= number_format($history->percentage, 1) ?>%
                    </p>
                    <p style="font-size: 1.3em;"><?= str_repeat('⭐', $this->Number->precision($history->percentage / 20, 0)) ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="has-text-centered mt-4">
            <?= $this->Html->link('View All History', ['action' => 'history'], ['class' => 'button is-info is-medium is-rounded']) ?>
        </div>
    </div>
    <?php endif; ?>
</div>

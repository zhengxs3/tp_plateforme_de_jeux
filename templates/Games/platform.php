

<div class="games-container">
    <?php foreach ($boardgames as $boardgame): ?>
        <a class="game-card" href="<?= $this->Url->build('/games/' . h($boardgame->name) . '?boardgame_id=' . $boardgame->id) ?>">
            <div class="game-box"></div>
            <span><?= h($boardgame->name) ?></span>
        </a>
    <?php endforeach; ?>
</div>
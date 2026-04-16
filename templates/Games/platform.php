

<div class="games-container">
    <?php foreach ($boardgames as $boardgame): ?>
        <a class="game-card" href="<?= $this->Url->build('/games/' . h($boardgame->name)) ?>">
            <div class="game-box"></div>
            <span><?= h($boardgame->name) ?></span>
        </a>
    <?php endforeach; ?>
</div>


<!-- <div class="games-container">
    <a class="game-card" href="<?= $this->Url->build('/games/mastermind') ?>">
        <div class="game-box"></div>
        <span>Mastermind</span>
    </a>

    <a class="game-card" href="<?= $this->Url->build('/games/filler') ?>">
        <div class="game-box"></div>
        <span>Filler</span>
    </a>

    <a class="game-card" href="<?= $this->Url->build('/games/labyrinthe') ?>">
        <div class="game-box"></div>
        <span>Labyrinthe</span>
    </a>
</div> -->
<?php
$colors = ['red', 'yellow', 'dodgerblue', 'limegreen', 'orange', 'purple', 'black', 'white'];

$secret = [];
for ($i = 0; $i < 4; $i++) {
    $secret[] = $colors[array_rand($colors)];
}
?>

<?= $this->Html->script('mastermind') ?>
<input type="hidden" id="boardgame-id" value="<?= h($boardgame_id) ?>">

<div class="padding-10">
    <div class="card-page">
        <h1>Mastermind</h1>

        <div class="score-line">
            score: <span id="score-value">0</span>
        </div>

        <div class="start-area" id="start-area">
            <button id="start-btn">Démarrer le jeu</button>
        </div>

        <div id="result-row"></div>

        <div class="square-2 padding-10">
            <div class="padding-b-10">
                <div class="row-circles guess-row">
                    <?php for ($i = 0; $i < 4; $i++): ?>
                        <div class="circle-2 guess-slot" data-index="<?= $i ?>"></div>
                    <?php endfor; ?>

                    <div class="padding-l-50">
                        <button id="validate-btn">Valider</button>
                    </div>
                </div>
            </div>

            <div class="row-circles palette-row">
                <?php foreach ($colors as $color): ?>
                    <div
                        class="circle-2 color-choice"
                        data-color="<?= h($color) ?>"
                        style="background: <?= h($color) ?>;"
                    ></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
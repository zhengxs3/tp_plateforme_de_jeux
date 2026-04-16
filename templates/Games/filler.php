<?= $this->Html->script('filler') ?>

<div class="padding-10">
    <div class="card-page">
        <h1>Filler - 2 joueurs</h1>

        <div id="info">
            Joueur 1 : <span id="score-p1">1</span>
            &nbsp; | &nbsp;
            Joueur 2 : <span id="score-p2">1</span>
        </div>

        <div id="turn-info">
            Tour actuel : <span id="current-player">Joueur 1</span>
        </div>

        <div id="board" class="filler-board"></div>

        <div id="controls" class="filler-controls"></div>

        <button id="restartBtn">Recommencer</button>

        <div id="message"></div>
    </div>
</div>
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Boardgame $boardgame
 * @var \Cake\Collection\CollectionInterface|string[] $games
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Boardgames'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="boardgames form content">
            <?= $this->Form->create($boardgame) ?>
            <fieldset>
                <legend><?= __('Add Boardgame') ?></legend>
                <?php
                    echo $this->Form->control('game_id', ['options' => $games]);
                    echo $this->Form->control('board_data');
                    echo $this->Form->control('board_type');
                    echo $this->Form->control('rows');
                    echo $this->Form->control('cols');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

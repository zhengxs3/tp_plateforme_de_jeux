<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MastermindSetting $mastermindSetting
 * @var \Cake\Collection\CollectionInterface|string[] $games
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Mastermind Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="mastermindSettings form content">
            <?= $this->Form->create($mastermindSetting) ?>
            <fieldset>
                <legend><?= __('Add Mastermind Setting') ?></legend>
                <?php
                    echo $this->Form->control('game_id', ['options' => $games]);
                    echo $this->Form->control('combination');
                    echo $this->Form->control('steps');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

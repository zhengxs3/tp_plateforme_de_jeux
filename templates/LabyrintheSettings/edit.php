<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LabyrintheSetting $labyrintheSetting
 * @var string[]|\Cake\Collection\CollectionInterface $boardgames
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $labyrintheSetting->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $labyrintheSetting->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Labyrinthe Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="labyrintheSettings form content">
            <?= $this->Form->create($labyrintheSetting) ?>
            <fieldset>
                <legend><?= __('Edit Labyrinthe Setting') ?></legend>
                <?php
                    echo $this->Form->control('boardgame_id', ['options' => $boardgames]);
                    echo $this->Form->control('grid');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

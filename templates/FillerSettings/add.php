<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FillerSetting $fillerSetting
 * @var \Cake\Collection\CollectionInterface|string[] $boardgames
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Filler Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="fillerSettings form content">
            <?= $this->Form->create($fillerSetting) ?>
            <fieldset>
                <legend><?= __('Add Filler Setting') ?></legend>
                <?php
                    echo $this->Form->control('boardgame_id', ['options' => $boardgames]);
                    echo $this->Form->control('grid');
                    echo $this->Form->control('colors');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

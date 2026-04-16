<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Boardgame $boardgame
 * @var string[]|\Cake\Collection\CollectionInterface $games
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $boardgame->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $boardgame->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Boardgames'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="boardgames form content">
            <?= $this->Form->create($boardgame) ?>
            <fieldset>
                <legend><?= __('Edit Boardgame') ?></legend>
                <?php
                    echo $this->Form->control('name');
                    echo $this->Form->control('board_data');
                    echo $this->Form->control('row_count');
                    echo $this->Form->control('col_count');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

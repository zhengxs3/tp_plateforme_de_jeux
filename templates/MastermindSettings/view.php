<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MastermindSetting $mastermindSetting
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Mastermind Setting'), ['action' => 'edit', $mastermindSetting->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Mastermind Setting'), ['action' => 'delete', $mastermindSetting->id], ['confirm' => __('Are you sure you want to delete # {0}?', $mastermindSetting->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Mastermind Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Mastermind Setting'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="mastermindSettings view content">
            <h3><?= h($mastermindSetting->combination) ?></h3>
            <table>
                <tr>
                    <th><?= __('Game') ?></th>
                    <td><?= $mastermindSetting->hasValue('game') ? $this->Html->link($mastermindSetting->game->game_type, ['controller' => 'Games', 'action' => 'view', $mastermindSetting->game->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Combination') ?></th>
                    <td><?= h($mastermindSetting->combination) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($mastermindSetting->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($mastermindSetting->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($mastermindSetting->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Steps') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($mastermindSetting->steps)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FillerSetting $fillerSetting
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Filler Setting'), ['action' => 'edit', $fillerSetting->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Filler Setting'), ['action' => 'delete', $fillerSetting->id], ['confirm' => __('Are you sure you want to delete # {0}?', $fillerSetting->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Filler Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Filler Setting'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="fillerSettings view content">
            <h3><?= h($fillerSetting->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Boardgame') ?></th>
                    <td><?= $fillerSetting->hasValue('boardgame') ? $this->Html->link($fillerSetting->boardgame->board_type, ['controller' => 'Boardgames', 'action' => 'view', $fillerSetting->boardgame->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($fillerSetting->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($fillerSetting->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($fillerSetting->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Grid') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($fillerSetting->grid)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Colors') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($fillerSetting->colors)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
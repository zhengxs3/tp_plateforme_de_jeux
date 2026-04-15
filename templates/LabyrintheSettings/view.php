<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LabyrintheSetting $labyrintheSetting
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Labyrinthe Setting'), ['action' => 'edit', $labyrintheSetting->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Labyrinthe Setting'), ['action' => 'delete', $labyrintheSetting->id], ['confirm' => __('Are you sure you want to delete # {0}?', $labyrintheSetting->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Labyrinthe Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Labyrinthe Setting'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="labyrintheSettings view content">
            <h3><?= h($labyrintheSetting->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Boardgame') ?></th>
                    <td><?= $labyrintheSetting->hasValue('boardgame') ? $this->Html->link($labyrintheSetting->boardgame->board_type, ['controller' => 'Boardgames', 'action' => 'view', $labyrintheSetting->boardgame->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($labyrintheSetting->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($labyrintheSetting->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($labyrintheSetting->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Grid') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($labyrintheSetting->grid)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
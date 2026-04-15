<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\LabyrintheSetting> $labyrintheSettings
 */
?>
<div class="labyrintheSettings index content">
    <?= $this->Html->link(__('New Labyrinthe Setting'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Labyrinthe Settings') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('boardgame_id') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($labyrintheSettings as $labyrintheSetting): ?>
                <tr>
                    <td><?= $this->Number->format($labyrintheSetting->id) ?></td>
                    <td><?= $labyrintheSetting->hasValue('boardgame') ? $this->Html->link($labyrintheSetting->boardgame->board_type, ['controller' => 'Boardgames', 'action' => 'view', $labyrintheSetting->boardgame->id]) : '' ?></td>
                    <td><?= h($labyrintheSetting->created) ?></td>
                    <td><?= h($labyrintheSetting->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $labyrintheSetting->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $labyrintheSetting->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $labyrintheSetting->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $labyrintheSetting->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
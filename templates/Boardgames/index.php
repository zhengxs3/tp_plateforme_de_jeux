<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Boardgame> $boardgames
 */
?>
<div class="boardgames index content">
    <?= $this->Html->link(__('New Boardgame'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Boardgames') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('game_id') ?></th>
                    <th><?= $this->Paginator->sort('board_type') ?></th>
                    <th><?= $this->Paginator->sort('rows') ?></th>
                    <th><?= $this->Paginator->sort('cols') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($boardgames as $boardgame): ?>
                <tr>
                    <td><?= $this->Number->format($boardgame->id) ?></td>
                    <td><?= $boardgame->hasValue('game') ? $this->Html->link($boardgame->game->game_type, ['controller' => 'Games', 'action' => 'view', $boardgame->game->id]) : '' ?></td>
                    <td><?= h($boardgame->board_type) ?></td>
                    <td><?= $this->Number->format($boardgame->rows) ?></td>
                    <td><?= $this->Number->format($boardgame->cols) ?></td>
                    <td><?= h($boardgame->created) ?></td>
                    <td><?= h($boardgame->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $boardgame->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $boardgame->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $boardgame->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $boardgame->id),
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
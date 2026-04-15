<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\MastermindSetting> $mastermindSettings
 */
?>
<div class="mastermindSettings index content">
    <?= $this->Html->link(__('New Mastermind Setting'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Mastermind Settings') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('game_id') ?></th>
                    <th><?= $this->Paginator->sort('combination') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mastermindSettings as $mastermindSetting): ?>
                <tr>
                    <td><?= $this->Number->format($mastermindSetting->id) ?></td>
                    <td><?= $mastermindSetting->hasValue('game') ? $this->Html->link($mastermindSetting->game->game_type, ['controller' => 'Games', 'action' => 'view', $mastermindSetting->game->id]) : '' ?></td>
                    <td><?= h($mastermindSetting->combination) ?></td>
                    <td><?= h($mastermindSetting->created) ?></td>
                    <td><?= h($mastermindSetting->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $mastermindSetting->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $mastermindSetting->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $mastermindSetting->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $mastermindSetting->id),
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
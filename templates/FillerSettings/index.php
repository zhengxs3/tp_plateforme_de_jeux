<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\FillerSetting> $fillerSettings
 */
?>
<div class="fillerSettings index content">
    <?= $this->Html->link(__('New Filler Setting'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Filler Settings') ?></h3>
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
                <?php foreach ($fillerSettings as $fillerSetting): ?>
                <tr>
                    <td><?= $this->Number->format($fillerSetting->id) ?></td>
                    <td><?= $fillerSetting->hasValue('boardgame') ? $this->Html->link($fillerSetting->boardgame->board_type, ['controller' => 'Boardgames', 'action' => 'view', $fillerSetting->boardgame->id]) : '' ?></td>
                    <td><?= h($fillerSetting->created) ?></td>
                    <td><?= h($fillerSetting->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $fillerSetting->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $fillerSetting->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $fillerSetting->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $fillerSetting->id),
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
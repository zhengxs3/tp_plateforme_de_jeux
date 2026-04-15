<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Boardgame $boardgame
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Boardgame'), ['action' => 'edit', $boardgame->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Boardgame'), ['action' => 'delete', $boardgame->id], ['confirm' => __('Are you sure you want to delete # {0}?', $boardgame->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Boardgames'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Boardgame'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="boardgames view content">
            <h3><?= h($boardgame->board_type) ?></h3>
            <table>
                <tr>
                    <th><?= __('Game') ?></th>
                    <td><?= $boardgame->hasValue('game') ? $this->Html->link($boardgame->game->game_type, ['controller' => 'Games', 'action' => 'view', $boardgame->game->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Board Type') ?></th>
                    <td><?= h($boardgame->board_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($boardgame->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Rows') ?></th>
                    <td><?= $this->Number->format($boardgame->rows) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cols') ?></th>
                    <td><?= $this->Number->format($boardgame->cols) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($boardgame->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($boardgame->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Board Data') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($boardgame->board_data)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Filler Settings') ?></h4>
                <?php if (!empty($boardgame->filler_settings)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Grid') ?></th>
                            <th><?= __('Colors') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($boardgame->filler_settings as $fillerSetting) : ?>
                        <tr>
                            <td><?= h($fillerSetting->id) ?></td>
                            <td><?= h($fillerSetting->grid) ?></td>
                            <td><?= h($fillerSetting->colors) ?></td>
                            <td><?= h($fillerSetting->created) ?></td>
                            <td><?= h($fillerSetting->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'FillerSettings', 'action' => 'view', $fillerSetting->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'FillerSettings', 'action' => 'edit', $fillerSetting->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'FillerSettings', 'action' => 'delete', $fillerSetting->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $fillerSetting->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Labyrinthe Settings') ?></h4>
                <?php if (!empty($boardgame->labyrinthe_settings)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Grid') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($boardgame->labyrinthe_settings as $labyrintheSetting) : ?>
                        <tr>
                            <td><?= h($labyrintheSetting->id) ?></td>
                            <td><?= h($labyrintheSetting->grid) ?></td>
                            <td><?= h($labyrintheSetting->created) ?></td>
                            <td><?= h($labyrintheSetting->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'LabyrintheSettings', 'action' => 'view', $labyrintheSetting->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'LabyrintheSettings', 'action' => 'edit', $labyrintheSetting->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'LabyrintheSettings', 'action' => 'delete', $labyrintheSetting->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $labyrintheSetting->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
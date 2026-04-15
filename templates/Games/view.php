<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Game $game
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Game'), ['action' => 'edit', $game->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Game'), ['action' => 'delete', $game->id], ['confirm' => __('Are you sure you want to delete # {0}?', $game->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Games'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Game'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="games view content">
            <h3><?= h($game->game_type) ?></h3>
            <table>
                <tr>
                    <th><?= __('Game Type') ?></th>
                    <td><?= h($game->game_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($game->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($game->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Winner User Id') ?></th>
                    <td><?= $this->Number->format($game->winner_user_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($game->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($game->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ended') ?></th>
                    <td><?= h($game->ended) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Boardgames') ?></h4>
                <?php if (!empty($game->boardgames)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Board Data') ?></th>
                            <th><?= __('Board Type') ?></th>
                            <th><?= __('Rows') ?></th>
                            <th><?= __('Cols') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($game->boardgames as $boardgame) : ?>
                        <tr>
                            <td><?= h($boardgame->id) ?></td>
                            <td><?= h($boardgame->board_data) ?></td>
                            <td><?= h($boardgame->board_type) ?></td>
                            <td><?= h($boardgame->rows) ?></td>
                            <td><?= h($boardgame->cols) ?></td>
                            <td><?= h($boardgame->created) ?></td>
                            <td><?= h($boardgame->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Boardgames', 'action' => 'view', $boardgame->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Boardgames', 'action' => 'edit', $boardgame->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Boardgames', 'action' => 'delete', $boardgame->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $boardgame->id),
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
                <h4><?= __('Related Mastermind Settings') ?></h4>
                <?php if (!empty($game->mastermind_settings)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Combination') ?></th>
                            <th><?= __('Steps') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($game->mastermind_settings as $mastermindSetting) : ?>
                        <tr>
                            <td><?= h($mastermindSetting->id) ?></td>
                            <td><?= h($mastermindSetting->combination) ?></td>
                            <td><?= h($mastermindSetting->steps) ?></td>
                            <td><?= h($mastermindSetting->created) ?></td>
                            <td><?= h($mastermindSetting->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'MastermindSettings', 'action' => 'view', $mastermindSetting->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'MastermindSettings', 'action' => 'edit', $mastermindSetting->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'MastermindSettings', 'action' => 'delete', $mastermindSetting->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $mastermindSetting->id),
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
                <h4><?= __('Related Users In Games') ?></h4>
                <?php if (!empty($game->users_in_games)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Final Score') ?></th>
                            <th><?= __('Chrono') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($game->users_in_games as $usersInGame) : ?>
                        <tr>
                            <td><?= h($usersInGame->id) ?></td>
                            <td><?= h($usersInGame->user_id) ?></td>
                            <td><?= h($usersInGame->final_score) ?></td>
                            <td><?= h($usersInGame->chrono) ?></td>
                            <td><?= h($usersInGame->created) ?></td>
                            <td><?= h($usersInGame->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'UsersInGames', 'action' => 'view', $usersInGame->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'UsersInGames', 'action' => 'edit', $usersInGame->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'UsersInGames', 'action' => 'delete', $usersInGame->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $usersInGame->id),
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
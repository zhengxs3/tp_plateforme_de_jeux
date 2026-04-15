<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsersInGame $usersInGame
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Users In Game'), ['action' => 'edit', $usersInGame->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Users In Game'), ['action' => 'delete', $usersInGame->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usersInGame->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Users In Games'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Users In Game'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usersInGames view content">
            <h3><?= h($usersInGame->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $usersInGame->hasValue('user') ? $this->Html->link($usersInGame->user->username, ['controller' => 'Users', 'action' => 'view', $usersInGame->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Game') ?></th>
                    <td><?= $usersInGame->hasValue('game') ? $this->Html->link($usersInGame->game->game_type, ['controller' => 'Games', 'action' => 'view', $usersInGame->game->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($usersInGame->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Final Score') ?></th>
                    <td><?= $this->Number->format($usersInGame->final_score) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chrono') ?></th>
                    <td><?= $this->Number->format($usersInGame->chrono) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($usersInGame->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($usersInGame->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsersInGame $usersInGame
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $games
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $usersInGame->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $usersInGame->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Users In Games'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usersInGames form content">
            <?= $this->Form->create($usersInGame) ?>
            <fieldset>
                <legend><?= __('Edit Users In Game') ?></legend>
                <?php
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('game_id', ['options' => $games]);
                    echo $this->Form->control('final_score');
                    echo $this->Form->control('chrono');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

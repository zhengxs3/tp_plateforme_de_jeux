<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>

    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')) ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'main']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>">Plateforme de jeux</a>
        </div>
        
        <div class="top-nav-links">
            <?= $this->Html->link('Games', ['controller' => 'Games', 'action' => 'platform']) ?>
            <?= $this->Html->link('Games_won', ['controller' => 'Games', 'action' => 'index']) ?>
            <?= $this->Html->link('Boardgames', ['controller' => 'Boardgames', 'action' => 'index']) ?>
            <?= $this->Html->link('Mastermind Settings', ['controller' => 'MastermindSettings', 'action' => 'index']) ?>

            <?php if (!empty($auth)) : ?>
                [<?= $this->Html->link('logout', ['controller' => 'Users', 'action' => 'logout']) ?>]
            <?php else : ?>
                [<?= $this->Html->link('login', ['controller' => 'Users', 'action' => 'login']) ?>]
            <?php endif; ?>
        </div>
    </nav>
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>

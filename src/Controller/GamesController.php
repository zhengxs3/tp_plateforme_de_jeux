<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Games Controller
 *
 * @property \App\Model\Table\GamesTable $Games
 */
class GamesController extends AppController
{
    public function platform()
    {
        $boardgames = $this->fetchTable('Boardgames')->find()->all();
        $this->set(compact('boardgames'));
    }

    public function mastermind()
    {
        $boardgame_id = $this->request->getQuery('boardgame_id');
        $this->set(compact('boardgame_id'));
    }

    public function filler()
    {
        $boardgame_id = $this->request->getQuery('boardgame_id');
        $this->set(compact('boardgame_id'));
    }

    public function labyrinthe()
    {
        $boardgame_id = $this->request->getQuery('boardgame_id');
        $this->set(compact('boardgame_id'));
    }



    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Games->find()
            ->contain(['Boardgames']);
        $games = $this->paginate($query);

        $this->set(compact('games'));
    }

    /**
     * View method
     *
     * @param string|null $id Game id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $game = $this->Games->get($id, contain: ['Boardgames', 'MastermindSettings', 'UsersInGames']);
        $this->set(compact('game'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */

    public function add()
{
    $this->request->allowMethod(['post']);
    $this->autoRender = false;

    $boardgameId = $this->request->getQuery('boardgame_id');

    // Si l'utilisateur connecté existe, on prend son id
    // sinon on met 1 temporairement pour les tests
    $user = $this->request->getAttribute('identity');
    $userId = $user ? $user->id : 1;

    if (empty($boardgameId)) {
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => false,
                'message' => 'boardgame_id manquant.'
            ]));
    }

    $connection = $this->Games->getConnection();

    try {
        $result = $connection->transactional(function () use ($boardgameId, $userId) {
            // 1. création de la partie
            $game = $this->Games->newEmptyEntity();
            $game->boardgame_id = $boardgameId;
            $game->status = 'started';

            if (!$this->Games->save($game)) {
                throw new \Exception('Échec de la création de la partie.');
            }

            // 2. création du lien utilisateur / partie
            $usersInGamesTable = $this->fetchTable('UsersInGames');

            $usersInGame = $usersInGamesTable->newEmptyEntity();
            $usersInGame->user_id = $userId;
            $usersInGame->game_id = $game->id;
            $usersInGame->final_score = null;
            $usersInGame->chrono = null;

            if (!$usersInGamesTable->save($usersInGame)) {
                throw new \Exception('Échec de la création du lien utilisateur-partie.');
            }

            return [
                'game_id' => $game->id,
                'users_in_game_id' => $usersInGame->id
            ];
        });

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => true,
                'message' => 'Partie démarrée avec succès.',
                'game_id' => $result['game_id'],
                'users_in_game_id' => $result['users_in_game_id']
            ]));
    } catch (\Exception $e) {
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
    }
}


    /**
     * Edit method
     *
     * @param string|null $id Game id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $game = $this->Games->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $game = $this->Games->patchEntity($game, $this->request->getData());
            if ($this->Games->save($game)) {
                $this->Flash->success(__('The game has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The game could not be saved. Please, try again.'));
        }
        $boardgames = $this->Games->Boardgames->find('list', [
            'keyField' => 'id',
            'valueField' => 'name'
        ])->all();
        $this->set(compact('game', 'boardgames'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Game id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $game = $this->Games->get($id);
        if ($this->Games->delete($game)) {
            $this->Flash->success(__('The game has been deleted.'));
        } else {
            $this->Flash->error(__('The game could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

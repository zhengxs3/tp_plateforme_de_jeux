<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * UsersInGames Controller
 *
 * @property \App\Model\Table\UsersInGamesTable $UsersInGames
 */
class UsersInGamesController extends AppController
{
    public function finish()
{
    $this->request->allowMethod(['post']);
    $this->autoRender = false;

    $usersInGameId = $this->request->getData('users_in_game_id');
    $finalScore = $this->request->getData('final_score');
    $chrono = $this->request->getData('chrono');

    if (empty($usersInGameId)) {
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => false,
                'message' => 'users_in_game_id manquant.'
            ]));
    }

    try {
        $usersInGame = $this->UsersInGames->get($usersInGameId);

        $usersInGame->final_score = $finalScore;
        $usersInGame->chrono = $chrono;

        if (!$this->UsersInGames->save($usersInGame)) {
            return $this->response
                ->withType('application/json')
                ->withStringBody(json_encode([
                    'success' => false,
                    'message' => 'Échec de l’enregistrement du résultat.',
                    'errors' => $usersInGame->getErrors()
                ]));
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'success' => true,
                'message' => 'Résultat enregistré avec succès.'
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
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UsersInGames->find()
            ->contain(['Users', 'Games']);
        $usersInGames = $this->paginate($query);

        $this->set(compact('usersInGames'));
    }

    /**
     * View method
     *
     * @param string|null $id Users In Game id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $usersInGame = $this->UsersInGames->get($id, contain: ['Users', 'Games']);
        $this->set(compact('usersInGame'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Users In Game id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usersInGame = $this->UsersInGames->get($id);
        if ($this->UsersInGames->delete($usersInGame)) {
            $this->Flash->success(__('The users in game has been deleted.'));
        } else {
            $this->Flash->error(__('The users in game could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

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
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $usersInGame = $this->UsersInGames->newEmptyEntity();
        if ($this->request->is('post')) {
            $usersInGame = $this->UsersInGames->patchEntity($usersInGame, $this->request->getData());
            if ($this->UsersInGames->save($usersInGame)) {
                $this->Flash->success(__('The users in game has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users in game could not be saved. Please, try again.'));
        }
        $users = $this->UsersInGames->Users->find('list', limit: 200)->all();
        $games = $this->UsersInGames->Games->find('list', limit: 200)->all();
        $this->set(compact('usersInGame', 'users', 'games'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Users In Game id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $usersInGame = $this->UsersInGames->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $usersInGame = $this->UsersInGames->patchEntity($usersInGame, $this->request->getData());
            if ($this->UsersInGames->save($usersInGame)) {
                $this->Flash->success(__('The users in game has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users in game could not be saved. Please, try again.'));
        }
        $users = $this->UsersInGames->Users->find('list', limit: 200)->all();
        $games = $this->UsersInGames->Games->find('list', limit: 200)->all();
        $this->set(compact('usersInGame', 'users', 'games'));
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

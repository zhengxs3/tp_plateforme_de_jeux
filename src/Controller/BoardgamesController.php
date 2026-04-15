<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Boardgames Controller
 *
 * @property \App\Model\Table\BoardgamesTable $Boardgames
 */
class BoardgamesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Boardgames->find()
            ->contain(['Games']);
        $boardgames = $this->paginate($query);

        $this->set(compact('boardgames'));
    }

    /**
     * View method
     *
     * @param string|null $id Boardgame id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $boardgame = $this->Boardgames->get($id, contain: ['Games', 'FillerSettings', 'LabyrintheSettings']);
        $this->set(compact('boardgame'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $boardgame = $this->Boardgames->newEmptyEntity();
        if ($this->request->is('post')) {
            $boardgame = $this->Boardgames->patchEntity($boardgame, $this->request->getData());
            if ($this->Boardgames->save($boardgame)) {
                $this->Flash->success(__('The boardgame has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The boardgame could not be saved. Please, try again.'));
        }
        $games = $this->Boardgames->Games->find('list', limit: 200)->all();
        $this->set(compact('boardgame', 'games'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Boardgame id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $boardgame = $this->Boardgames->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $boardgame = $this->Boardgames->patchEntity($boardgame, $this->request->getData());
            if ($this->Boardgames->save($boardgame)) {
                $this->Flash->success(__('The boardgame has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The boardgame could not be saved. Please, try again.'));
        }
        $games = $this->Boardgames->Games->find('list', limit: 200)->all();
        $this->set(compact('boardgame', 'games'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Boardgame id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $boardgame = $this->Boardgames->get($id);
        if ($this->Boardgames->delete($boardgame)) {
            $this->Flash->success(__('The boardgame has been deleted.'));
        } else {
            $this->Flash->error(__('The boardgame could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * LabyrintheSettings Controller
 *
 * @property \App\Model\Table\LabyrintheSettingsTable $LabyrintheSettings
 */
class LabyrintheSettingsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->LabyrintheSettings->find()
            ->contain(['Boardgames']);
        $labyrintheSettings = $this->paginate($query);

        $this->set(compact('labyrintheSettings'));
    }

    /**
     * View method
     *
     * @param string|null $id Labyrinthe Setting id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $labyrintheSetting = $this->LabyrintheSettings->get($id, contain: ['Boardgames']);
        $this->set(compact('labyrintheSetting'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $labyrintheSetting = $this->LabyrintheSettings->newEmptyEntity();
        if ($this->request->is('post')) {
            $labyrintheSetting = $this->LabyrintheSettings->patchEntity($labyrintheSetting, $this->request->getData());
            if ($this->LabyrintheSettings->save($labyrintheSetting)) {
                $this->Flash->success(__('The labyrinthe setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The labyrinthe setting could not be saved. Please, try again.'));
        }
        $boardgames = $this->LabyrintheSettings->Boardgames->find('list', limit: 200)->all();
        $this->set(compact('labyrintheSetting', 'boardgames'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Labyrinthe Setting id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $labyrintheSetting = $this->LabyrintheSettings->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $labyrintheSetting = $this->LabyrintheSettings->patchEntity($labyrintheSetting, $this->request->getData());
            if ($this->LabyrintheSettings->save($labyrintheSetting)) {
                $this->Flash->success(__('The labyrinthe setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The labyrinthe setting could not be saved. Please, try again.'));
        }
        $boardgames = $this->LabyrintheSettings->Boardgames->find('list', limit: 200)->all();
        $this->set(compact('labyrintheSetting', 'boardgames'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Labyrinthe Setting id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $labyrintheSetting = $this->LabyrintheSettings->get($id);
        if ($this->LabyrintheSettings->delete($labyrintheSetting)) {
            $this->Flash->success(__('The labyrinthe setting has been deleted.'));
        } else {
            $this->Flash->error(__('The labyrinthe setting could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

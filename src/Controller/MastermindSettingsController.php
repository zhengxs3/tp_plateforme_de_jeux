<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * MastermindSettings Controller
 *
 * @property \App\Model\Table\MastermindSettingsTable $MastermindSettings
 */
class MastermindSettingsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->MastermindSettings->find()
            ->contain(['Games']);
        $mastermindSettings = $this->paginate($query);

        $this->set(compact('mastermindSettings'));
    }

    /**
     * View method
     *
     * @param string|null $id Mastermind Setting id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $mastermindSetting = $this->MastermindSettings->get($id, contain: ['Games']);
        $this->set(compact('mastermindSetting'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $mastermindSetting = $this->MastermindSettings->newEmptyEntity();
        if ($this->request->is('post')) {
            $mastermindSetting = $this->MastermindSettings->patchEntity($mastermindSetting, $this->request->getData());
            if ($this->MastermindSettings->save($mastermindSetting)) {
                $this->Flash->success(__('The mastermind setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The mastermind setting could not be saved. Please, try again.'));
        }
        $games = $this->MastermindSettings->Games->find('list', limit: 200)->all();
        $this->set(compact('mastermindSetting', 'games'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Mastermind Setting id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $mastermindSetting = $this->MastermindSettings->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $mastermindSetting = $this->MastermindSettings->patchEntity($mastermindSetting, $this->request->getData());
            if ($this->MastermindSettings->save($mastermindSetting)) {
                $this->Flash->success(__('The mastermind setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The mastermind setting could not be saved. Please, try again.'));
        }
        $games = $this->MastermindSettings->Games->find('list', limit: 200)->all();
        $this->set(compact('mastermindSetting', 'games'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Mastermind Setting id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $mastermindSetting = $this->MastermindSettings->get($id);
        if ($this->MastermindSettings->delete($mastermindSetting)) {
            $this->Flash->success(__('The mastermind setting has been deleted.'));
        } else {
            $this->Flash->error(__('The mastermind setting could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

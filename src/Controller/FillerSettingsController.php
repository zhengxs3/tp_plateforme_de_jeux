<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * FillerSettings Controller
 *
 * @property \App\Model\Table\FillerSettingsTable $FillerSettings
 */
class FillerSettingsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->FillerSettings->find()
            ->contain(['Boardgames']);
        $fillerSettings = $this->paginate($query);

        $this->set(compact('fillerSettings'));
    }

    /**
     * View method
     *
     * @param string|null $id Filler Setting id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $fillerSetting = $this->FillerSettings->get($id, contain: ['Boardgames']);
        $this->set(compact('fillerSetting'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $fillerSetting = $this->FillerSettings->newEmptyEntity();
        if ($this->request->is('post')) {
            $fillerSetting = $this->FillerSettings->patchEntity($fillerSetting, $this->request->getData());
            if ($this->FillerSettings->save($fillerSetting)) {
                $this->Flash->success(__('The filler setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The filler setting could not be saved. Please, try again.'));
        }
        $boardgames = $this->FillerSettings->Boardgames->find('list', limit: 200)->all();
        $this->set(compact('fillerSetting', 'boardgames'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Filler Setting id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $fillerSetting = $this->FillerSettings->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $fillerSetting = $this->FillerSettings->patchEntity($fillerSetting, $this->request->getData());
            if ($this->FillerSettings->save($fillerSetting)) {
                $this->Flash->success(__('The filler setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The filler setting could not be saved. Please, try again.'));
        }
        $boardgames = $this->FillerSettings->Boardgames->find('list', limit: 200)->all();
        $this->set(compact('fillerSetting', 'boardgames'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Filler Setting id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $fillerSetting = $this->FillerSettings->get($id);
        if ($this->FillerSettings->delete($fillerSetting)) {
            $this->Flash->success(__('The filler setting has been deleted.'));
        } else {
            $this->Flash->error(__('The filler setting could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

<?php
namespace App\Repositories;

use illuminate\Database\Eloquent\Model;
abstract class Repository {

    protected $model;

    public function __construct(Model $model) {
        $this->model = $model;
    }

    public function all(){
        return $this->model->all();
    }

    public function create(Array $data) {
        return $this->model->create($data);
    }

    public function find($id){
        return $this->model->findOrFail($id);
    }

    public function update($id, Array $data){
        $record = $this->model->findOrFail($id);
        $record->update($data);

        return $record;
    }

    public function delete($id) {
        return $this->model->destroy($id);
    }

      public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

}
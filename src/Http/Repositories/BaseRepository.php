<?php

namespace Alfabet\Http\Repositories;

use Alfabet\Http\Contracts\BaseContract;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseContract
{
    protected $_model;
    public function __construct()
    {
        $this->setModel();
    }
    abstract public function model();
    public function setModel()
    {
        $this->_model = app()->make($this->model());
    }
    public function all()
    {
        return $this->_model->get();
    }
    public function withPaginate(int $limit)
    {
        return $this->_model->paginate($limit);
    }
    public function find($id)
    {
        return $this->_model->find($id);
    }
    public function create(array $payload)
    {
        return $this->_model->create($payload);
    }
    public function update($id, array $payload)
    {
        $data = $this->find($id);
        return $data->update($payload);
    }
    public function delete($id)
    {
        $data = $this->find($id);
        return $data->delete();
    }
}

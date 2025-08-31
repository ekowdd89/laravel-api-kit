<?php

namespace Alfabet\Http\Contracts;


interface BaseContract
{
    public function all();
    public function withPaginate(int $limit);
    public function find($id);
    public function create(array $payload);
    public function update($id, array $payload);
    public function delete($id);
}

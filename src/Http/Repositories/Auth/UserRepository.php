<?php

namespace Alfabet\Http\Repositories\Auth;

use Alfabet\Http\Contracts\UserContract;
use Alfabet\Http\Repositories\BaseRepository;

class UserRepository extends BaseRepository implements UserContract
{
    public function model()
    {
        return \Alfabet\Models\User::class;
    }
    public function avatar($id, $paylod)
    {
        $_avatar = $this->find($id);

        return $_avatar->update($paylod);
    }
    public function findByEmail($email)
    {
        return $this->_model->where('email', $email)->first();
    }
}

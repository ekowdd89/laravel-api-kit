<?php

namespace Alfabet\Http\Contracts;



interface UserContract
{
    public function findByEmail($email);
    public function avatar($id, $paylod);
}

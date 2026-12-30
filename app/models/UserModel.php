<?php

class UserModel
{
    private $file = 'data/user.json';

    //Proses login
    public function login($username, $password)
    {
        $data = json_decode(
            file_get_contents($this->file),
            true
        );

        foreach ($data as $user) {
            if(
                $user['username'] == $username &&
                $user['password'] == $password
            ) {
                return $user;
            }
        }
        return false;
    }
}

?>
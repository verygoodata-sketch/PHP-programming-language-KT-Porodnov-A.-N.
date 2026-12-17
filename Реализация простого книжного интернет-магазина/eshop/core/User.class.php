<?php

class User
{
    public ?int $id;
    public string $login;
    public string $password;
    public string $email;
    public ?string $created;

    public function __construct(
        string $login,
        string $password,
        string $email = '',
        ?int $id = null,
        ?string $created = null
    ) {
        $this->id = $id;
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
        $this->created = $created;
    }
}

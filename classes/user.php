<?php

class User {
    public $nama;
    protected $email;
    private $password;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }
}
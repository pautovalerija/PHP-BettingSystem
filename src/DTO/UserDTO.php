<?php
namespace App\DTO;

class UserDTO {
    public int $id;
    public string $name;
    public string $currency;
    public float $balance;

    public function __construct($id, $name, $currency, $balance) {
        $this->id = $id;
        $this->name = $name;
        $this->currency = $currency;
        $this->balance = $balance;
    }
}
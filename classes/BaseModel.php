<?php

class BaseModel
{
    protected $koneksi;

    public function __construct($db)
    {
        $this->koneksi = $db;
    }
}
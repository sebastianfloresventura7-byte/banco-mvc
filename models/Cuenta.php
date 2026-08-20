<?php

class Cuenta
{
    private $cliente = 'Noe jesus Diaz';
    private $numero = '1001-1234567';
    private $saldo = 15000.00;

    public function obtenerDatos()
    {
        return [
            'cliente' => $this->cliente,
            'numero' => $this->numero,
            'saldo' => $this->saldo
        ];
    }
}

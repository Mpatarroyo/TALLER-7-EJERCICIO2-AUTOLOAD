<?php

namespace Models;

class Bus
{
    private $placa;
    private $capacidadPasajeros;
    private $precioPasaje;
    private $pasajerosActuales = 0;
    private $subirPasajeros = 0;
    private $bajarPasajeros = 0;

    public function __construct(string $placa, int $capacidadPasajeros, float $precioPasaje, int $pasajerosActuales = 0, int $subirPasajeros = 0, int $bajarPasajeros = 0
    ) {
       
$this->placa= $placa;
$this->capacidadPasajeros= $capacidadPasajeros;
$this->precioPasaje = $precioPasaje;
$this->pasajerosActuales = $pasajerosActuales;
$this->subirPasajeros = $subirPasajeros;
$this->bajarPasajeros = $bajarPasajeros;

    }

    public function getPlaca()
    {
        return $this->placa;
    }

    public function getCapacidad()
    {
        return $this->capacidadPasajeros;
    }

    public function getCapacidadPasajeros()
    {
        return $this->capacidadPasajeros;
    }

    public function getPrecioPasaje()
    {
        return $this->precioPasaje;
    }

    public function getPasajerosActuales()
    {
        return $this->pasajerosActuales;
    }

    public function getSubirPasajeros()
    {
        return $this->subirPasajeros;
    }

    public function getBajarPasajeros()
    {
        return $this->bajarPasajeros;
    }

    public function getBajarrPasajeros()
    {
        return $this->getBajarPasajeros();
    }

    public function setPlaca($placa)
    {
        $this->placa = $placa;
    }

    public function setCapacidad($capacidadPasajeros)
    {
        $this->capacidadPasajeros = $capacidadPasajeros;
    }

    public function setPrecioPasaje($precioPasaje)
    {
        $this->precioPasaje = $precioPasaje;
    }

    public function setPasajerosActuales($pasajerosActuales)
    {
        $this->pasajerosActuales = $pasajerosActuales;
    }

    public function setSubirPasajeros($subirPasajeros)
    {
        $this->subirPasajeros = $subirPasajeros;
    }

    public function setBajarPasajeros($bajarPasajeros)
    {
        $this->bajarPasajeros = $bajarPasajeros;
    }

    public function subirPasajeros($pasajeros)
    {
        if ($pasajeros > 0 && ($this->pasajerosActuales + $pasajeros) <= $this->capacidadPasajeros) {
            $this->pasajerosActuales += $pasajeros;
            $this->subirPasajeros += $pasajeros;
        }
    }

    public function bajarPasajeros($pasajeros)
    {
        if ($pasajeros > 0 && $pasajeros <= $this->pasajerosActuales) {
            $this->pasajerosActuales -= $pasajeros;
            $this->bajarPasajeros += $pasajeros;
        }
    }

    public function calcularValorTotalPasajeros()
    {
        return $this->subirPasajeros * $this->precioPasaje;
    }

    public function ValorFinal()
    {
        return $this->calcularValorTotalPasajeros();
    }

    public function mostrarInfo()
    {
        return "Placa: {$this->placa} | Capacidad: {$this->capacidadPasajeros} | "
            . "Pasajeros actuales: {$this->pasajerosActuales} | "
            . "Pasajeros que subieron: {$this->subirPasajeros} | "
            . "Pasajeros que bajaron: {$this->bajarPasajeros} | "
            . "Valor total: " . number_format($this->calcularValorTotalPasajeros(), 0, ',', '.');
    }
}

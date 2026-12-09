<?php

namespace Controllers;

use Models\Bus;
use Views\VistaBus;


class BusController
{
    private $vista;

    public function __construct(VistaBus $vista)
    {
        $this->vista = $vista;
    }

    public function demostrar()
    {
        $bus1 = new Bus("CTZ-123", 35, 12000);
        $bus1->subirPasajeros(20);
        $bus1->bajarPasajeros(5);

        $bus2 = new Bus("CTZ-456", 30, 15000);
        $bus2->subirPasajeros(22);
        $bus2->bajarPasajeros(7);

        $buses = [$bus1, $bus2];

        foreach ($buses as $bus) {
            $this->vista->mostrarBus($bus);
        }
    }
}


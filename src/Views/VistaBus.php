<?php

namespace Views;

use Models\Bus;

class VistaBus
{
    public function mostrarBus(Bus $bus)
    {
        echo $bus->mostrarInfo() . "<br>";
    }
}
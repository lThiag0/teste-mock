<?php

class Calculadora {
    private $logger;

    public function __construct($logger) {
        $this->logger = $logger;
    }

    public function somar($a, $b) {
        $resultado = $a + $b;
        $this->logger->info("Somando $a + $b = $resultado");
        return $resultado;
    }
}

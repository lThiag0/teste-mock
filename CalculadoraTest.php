<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calculadora.php';

class CalculadoraTest extends TestCase {

    public function testSomarComMock() {
        // Criando um mock para o "logger"
        $loggerMock = $this->createMock(stdClass::class);
        $loggerMock->method('info')->willReturn(true);

        // Instancia a classe com o mock
        $calc = new Calculadora($loggerMock);

        // Executa o método
        $resultado = $calc->somar(5, 3);

        // Verifica se o resultado está correto
        $this->assertEquals(8, $resultado);
    }
}

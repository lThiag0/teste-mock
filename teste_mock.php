<?php
// Classe que depende de um "serviço externo"
class ServicoEmail {
    public function enviar($destinatario, $mensagem) {
        // Aqui seria o envio real de e-mail
        echo "E-mail enviado para $destinatario: $mensagem\n";
    }
}

// Classe principal que usa o serviço de e-mail
class Pedido {
    private $servicoEmail;

    public function __construct($servicoEmail) {
        $this->servicoEmail = $servicoEmail;
    }

    public function concluir($cliente) {
        // Usa o serviço para notificar o cliente
        $mensagem = "Seu pedido foi concluído com sucesso!";
        $this->servicoEmail->enviar($cliente, $mensagem);
        return "Pedido concluído";
    }
}

// ==========================
// TESTE USANDO MOCK
// ==========================

// Criamos um mock manual do ServicoEmail
class MockServicoEmail {
    public $mensagemEnviada = false;
    public $destinatario = "";
    public $mensagem = "";

    public function enviar($destinatario, $mensagem) {
        // Simula o envio, sem realmente enviar
        $this->mensagemEnviada = true;
        $this->destinatario = $destinatario;
        $this->mensagem = $mensagem;
    }
}

// Criando o mock e injetando no Pedido
$mock = new MockServicoEmail();
$pedido = new Pedido($mock);

// Executa o método a ser testado
$resultado = $pedido->concluir("cliente@teste.com");

// Exibe os resultados do teste
echo "==== RESULTADO DO TESTE ====\n";
echo "Método retornou: $resultado\n";
echo "Mock enviou mensagem? " . ($mock->mensagemEnviada ? "Sim" : "Não") . "\n";
echo "Destinatário: {$mock->destinatario}\n";
echo "Mensagem: {$mock->mensagem}\n";

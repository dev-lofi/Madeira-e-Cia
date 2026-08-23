<?php
$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["txtNome"]);
    $valorCompra = floatval($_POST["txtValorCompra"]);
    $formaPagamento = $_POST["cmbPag"];

    $desconto = 0;

    if ($formaPagamento == "deposito") {

        // Depósito possui 10% de desconto
        $desconto = $valorCompra * 0.10;
        $formaPagamentoTexto = "depósito";

    } elseif ($formaPagamento == "boleto") {

        // Boleto possui 8% de desconto
        $desconto = $valorCompra * 0.08;
        $formaPagamentoTexto = "boleto";

    } elseif ($formaPagamento == "cartaoCredito") {

        // Cartão de crédito não possui desconto
        $desconto = 0;
        $formaPagamentoTexto = "cartão de crédito";

    } else {

        $mensagem = "Forma de pagamento inválida.";
        $tipoMensagem = "erro";
    }

    if ($tipoMensagem != "erro") {

        $valorFinal = $valorCompra - $desconto;

        $valorCompraFormatado = number_format($valorCompra, 2, ",", ".");
        $descontoFormatado = number_format($desconto, 2, ",", ".");
        $valorFinalFormatado = number_format($valorFinal, 2, ",", ".");

        $mensagem = "
            <strong>Olá, $nome!</strong><br><br>
            Valor da compra: <strong>R$ $valorCompraFormatado</strong><br>
            Forma de pagamento: <strong>$formaPagamentoTexto</strong><br>
            Desconto: <strong>R$ $descontoFormatado</strong><br>
            Valor final: <strong>R$ $valorFinalFormatado</strong>
        ";

        $tipoMensagem = "sucesso";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Madeira e Cia - Promoção de Aniversário</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <header>
            <div class="logo">🪵</div>

            <h1>Madeira e Cia</h1>

            <p>Promoção de Aniversário</p>
        </header>

        <main>

            <h2>Calcule seu desconto</h2>

            <p class="descricao">
                Preencha os dados abaixo para descobrir o valor final
                da sua compra.
            </p>

            <form method="POST" action="">

                <div class="campo">
                    <label for="txtNome">Nome do cliente</label>

                    <input
                        type="text"
                        id="txtNome"
                        name="txtNome"
                        placeholder="Digite seu nome"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="txtValorCompra">Valor da compra</label>

                    <input
                        type="number"
                        id="txtValorCompra"
                        name="txtValorCompra"
                        placeholder="Ex.: 1500.00"
                        min="0"
                        step="0.01"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="cmbPag">Forma de pagamento</label>

                    <select id="cmbPag" name="cmbPag" required>

                        <option value="">
                            Selecione uma opção
                        </option>

                        <option value="deposito">
                            Depósito - 10% de desconto
                        </option>

                        <option value="boleto">
                            Boleto - 8% de desconto
                        </option>

                        <option value="cartaoCredito">
                            Cartão de crédito - sem desconto
                        </option>

                    </select>
                </div>

                <button type="submit">
                    Calcular desconto
                </button>

            </form>

            <?php if ($mensagem != ""): ?>

                <div class="resultado <?php echo $tipoMensagem; ?>">
                    <?php echo $mensagem; ?>
                </div>

            <?php endif; ?>

        </main>

        <footer>
            <p>Madeira e Cia Ltda. © 2026</p>
            <p>Promoção de aniversário</p>
        </footer>

    </div>

    <!--
    COMENTÁRIO REFLEXIVO

    Para desenvolver esta página, primeiro analisei o código fornecido
    e identifiquei que os percentuais de desconto do boleto e do depósito
    estavam invertidos.

    O boleto deveria receber 8% de desconto, portanto utilizei a fórmula
    valor da compra * 0.08. Já o depósito deveria receber 10%, então utilizei
    valor da compra * 0.10. Para o cartão de crédito, mantive o desconto
    igual a zero.

    Depois do cálculo do desconto, subtraí o valor do desconto do valor
    original da compra para encontrar o valor final que o cliente deverá
    pagar.

    Também utilizei a função number_format() para apresentar os valores
    monetários com duas casas decimais e com a formatação utilizada no
    Brasil.

    Para criar a interface, desenvolvi um formulário utilizando HTML e
    personalizei sua aparência utilizando CSS. O formulário recebe o nome,
    o valor da compra e a forma de pagamento e envia essas informações
    utilizando o método POST para o próprio arquivo PHP.

    Por fim, foram considerados os três cenários possíveis: depósito,
    boleto e cartão de crédito. Dessa forma, cada forma de pagamento possui
    seu respectivo desconto e o usuário recebe uma mensagem contendo o
    valor original, o desconto e o valor final da compra.
    -->

</body>

</html>
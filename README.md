# Madeira e Cia

## Sobre o projeto

Este projeto foi desenvolvido para a promoção de aniversário da empresa fictícia Madeira e Cia Ltda.

O sistema permite que o cliente informe seu nome, o valor da compra e a forma de pagamento. A partir dessas informações, o sistema calcula automaticamente o desconto e apresenta o valor final da compra.

## Regras de desconto

- Depósito: 10% de desconto
- Boleto: 8% de desconto
- Cartão de crédito: sem desconto

## Tecnologias utilizadas

- HTML
- CSS
- PHP
- XAMPP

## Funcionamento

O formulário coleta os dados do cliente e envia as informações pelo método POST para o arquivo PHP.

O PHP verifica a forma de pagamento e aplica o desconto correspondente:

- Para depósito, é aplicado 10%.
- Para boleto, é aplicado 8%.
- Para cartão de crédito, não é aplicado desconto.

Depois, o sistema calcula o valor final subtraindo o desconto do valor original da compra.

Os valores são apresentados com duas casas decimais e formatação monetária brasileira.

## Testes realizados

Foram realizados três testes:

1. Depósito — compra de R$ 1.000,00 → desconto de R$ 100,00 → valor final de R$ 900,00.
2. Boleto — compra de R$ 1.000,00 → desconto de R$ 80,00 → valor final de R$ 920,00.
3. Cartão de crédito — compra de R$ 1.000,00 → desconto de R$ 0,00 → valor final de R$ 1.000,00.

Os três cenários apresentaram os resultados esperados.

## Estrutura do projeto

```text
Madeira-e-Cia/
├── index.php
├── style.css
├── README.md
└── prints/
    ├── print_01_deposito.png
    ├── print_02_boleto.png
    └── print_03_cartao.png

Desenvolvido por João Lucas
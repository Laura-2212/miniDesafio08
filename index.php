<?php 
$empresa = "XYZZ";

// 1. Definindo e CHAMANDO a função de boas-vindas
function BoasVindas($nomeEmpresa) {
    echo "Bem-vindo a $nomeEmpresa, a mais hipada do mercado <br>";
}

BoasVindas($empresa); // Chamada necessária para exibir o texto


// 2. Classificação (Adicionado ; no final do segundo echo)
function classificarEmpresa($funcionarios) {
    if ($funcionarios < 50) {
        return "Pequeno porte";
    } else {
        return "Medio ou grande porte";
    }
}

echo classificarEmpresa(15) . "<br>";
echo classificarEmpresa(200) . "<br>"; 


// 3. Mensagem Simples (Adicionado ; no final da chamada)
function MensagemBoasVindas() {
    echo "Bem vindo ao site da empresa <br>";
}

MensagemBoasVindas();
?>
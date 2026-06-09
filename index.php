<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            /* Para conter o box-shadow */
        }

        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .exercicio:last-child {
            border-bottom: none;
        }

        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .resultado strong {
            color: #004a99;
        }

        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }

        ul,
        ol {
            padding-left: 20px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>

        <?php
        // Bloco de código PHP começa aqui
        

        // SEQUENCIAIS (VARIÁVEIS E OPERADORES)
        

        // 1. Soma
        echo "<div class='exercicio'>";
        echo "<h3>1. Soma</h3>";
        $n1 = 12;
        $n2 = 8;
        $soma = $n1 + $n2;
        echo "<p>Valores: <code>$n1</code> e <code>$n2</code></p>";
        echo "<div class='resultado'>A soma dos números é: <strong>$soma</strong></div>";
        echo "</div>";

        // 2. Média
        echo "<div class='exercicio'>";
        echo "<h3>2. Média Aritmética</h3>";
        $nota1 = 8.5;
        $nota2 = 5.0;
        $nota3 = 7.5;
        $media = ($nota1 + $nota2 + $nota3) / 3;
        echo "<p>Notas: <code>$nota1</code>, <code>$nota2</code>, <code>$nota3</code></p>";
        echo "<div class='resultado'>A média das notas é: <strong>" . number_format($media, 1) . "</strong></div>";
        echo "</div>";

        // 3. Metros para Centímetros
        echo "<div class='exercicio'>";
        echo "<h3>3. Metros para Centímetros</h3>";
        $metros = 2.5;
        $centimetros = $metros * 100;
        echo "<p>Valor informado: <code>$metros metros</code></p>";
        echo "<div class='resultado'>O correspondente em centímetros é: <strong>$centimetros cm</strong></div>";
        echo "</div>";

        // 4. Área do Retângulo
        echo "<div class='exercicio'>";
        echo "<h3>4. Área do Retângulo</h3>";
        $base = 10;
        $altura = 5;
        $area = $base * $altura;
        echo "<p>Base: <code>$base</code> | Altura: <code>$altura</code></p>";
        echo "<div class='resultado'>A área do retângulo é: <strong>$area</strong></div>";
        echo "</div>";



        // CONDICIONAIS (IF / ELSE)
        

        // 5. Positivo ou Negativo
        echo "<div class='exercicio'>";
        echo "<h3>5. Positivo ou Negativo</h3>";
        $numSinal = -7;
        echo "<p>Número: <code>$numSinal</code></p>";
        if ($numSinal > 0) {
            $classificacao = "Positivo";
        } elseif ($numSinal < 0) {
            $classificacao = "Negativo";
        } else {
            $classificacao = "Zero";
        }
        echo "<div class='resultado'>O número é: <strong>$classificacao</strong></div>";
        echo "</div>";

        // 6. Maioridade
        echo "<div class='exercicio'>";
        echo "<h3>6. Maioridade</h3>";
        $idade = 20;
        echo "<p>Idade: <code>$idade anos</code></p>";
        if ($idade >= 18) {
            $statusIdade = "Maior de idade";
        } else {
            $statusIdade = "Menor de idade";
        }
        echo "<div class='resultado'>A pessoa é: <strong>$statusIdade</strong></div>";
        echo "</div>";

        // 7. Aprovação
        echo "<div class='exercicio'>";
        echo "<h3>7. Aprovação</h3>";
        $mediaFinal = 6.5;
        echo "<p>Média Final: <code>$mediaFinal</code></p>";
        if ($mediaFinal >= 6.0) {
            $situacao = "Aprovado";
        } else {
            $situacao = "Reprovado";
        }
        echo "<div class='resultado'>Situação do aluno: <strong>$situacao</strong></div>";
        echo "</div>";

        // 8. Maior de Dois
        echo "<div class='exercicio'>";
        echo "<h3>8. Maior de Dois</h3>";
        $valorA = 45;
        $valorB = 23;
        echo "<p>Valor A: <code>$valorA</code> | Valor B: <code>$valorB</code></p>";
        if ($valorA > $valorB) {
            $maior = $valorA;
        } else {
            $maior = $valorB;
        }
        echo "<div class='resultado'>O maior número é: <strong>$maior</strong></div>";
        echo "</div>";



        // CONDICIONAIS (SWITCH CASE)
        

        // 9. Dia da Semana
        echo "<div class='exercicio'>";
        echo "<h3>9. Dia da Semana</h3>";
        $diaNum = 3;
        echo "<p>Número do dia: <code>$diaNum</code></p>";
        switch ($diaNum) {
            case 1:
                $diaNome = "Domingo";
                break;
            case 2:
                $diaNome = "Segunda-feira";
                break;
            case 3:
                $diaNome = "Terça-feira";
                break;
            case 4:
                $diaNome = "Quarta-feira";
                break;
            case 5:
                $diaNome = "Quinta-feira";
                break;
            case 6:
                $diaNome = "Sexta-feira";
                break;
            case 7:
                $diaNome = "Sábado";
                break;
            default:
                $diaNome = "Dia inválido";
        }
        echo "<div class='resultado'>Dia correspondente: <strong>$diaNome</strong></div>";
        echo "</div>";

        // 10. Vogal ou Consoante
        echo "<div class='exercicio'>";
        echo "<h3>10. Vogal ou Consoante</h3>";
        $letra = "E";
        echo "<p>Letra definida: <code>$letra</code></p>";
        $letraMinuscula = strtolower($letra);
        switch ($letraMinuscula) {
            case 'a':
            case 'e':
            case 'i':
            case 'o':
            case 'u':
                $tipoLetra = "Vogal";
                break;
            default:
                $tipoLetra = "Consoante";
        }
        echo "<div class='resultado'>A letra é uma: <strong>$tipoLetra</strong></div>";
        echo "</div>";

        // 11. Status do Pedido
        echo "<div class='exercicio'>";
        echo "<h3>11. Status do Pedido</h3>";
        $status = "em_preparacao";
        echo "<p>Status atual da chave: <code>$status</code></p>";
        switch ($status) {
            case "aguardando":
                $msgStatus = "Seu pagamento foi confirmado! Aguardando separação.";
                break;
            case "em_preparacao":
                $msgStatus = "Seu pedido está sendo embalado com muito carinho.";
                break;
            case "enviado":
                $msgStatus = "Boa notícia! Seu pedido já está com a transportadora.";
                break;
            case "concluido":
                $msgStatus = "Pedido entregue. Obrigado por comprar conosco!";
                break;
            default:
                $msgStatus = "Status não identificado.";
        }
        echo "<div class='resultado'>Mensagem: <strong>$msgStatus</strong></div>";
        echo "</div>";



        // LAÇOS DE REPETIÇÃO (FOR)
        

        // 12. Contagem 1-10
        echo "<div class='exercicio'>";
        echo "<h3>12. Contagem de 1 a 10 (For)</h3>";
        echo "<div class='resultado'>";
        for ($i = 1; $i <= 10; $i++) {
            echo "<strong>$i</strong> ";
        }
        echo "</div>";
        echo "</div>";

        // 13. Pares de 1 a 20
        echo "<div class='exercicio'>";
        echo "<h3>13. Pares de 1 a 20 (For)</h3>";
        echo "<div class='resultado'>";
        for ($i = 1; $i <= 20; $i++) {
            if ($i % 2 == 0) {
                echo "<strong>$i</strong> ";
            }
        }
        echo "</div>";
        echo "</div>";

        // 14. Tabuada
        echo "<div class='exercicio'>";
        echo "<h3>14. Tabuada (For)</h3>";
        $tabuadaNumero = 7;
        echo "<p>Tabuada do número: <code>$tabuadaNumero</code></p>";
        echo "<div class='resultado'>";
        for ($i = 1; $i <= 10; $i++) {
            $resultadoTabuada = $tabuadaNumero * $i;
            echo "$tabuadaNumero x $i = <strong>$resultadoTabuada</strong><br>";
        }
        echo "</div>";
        echo "</div>";



        // LAÇOS DE REPETIÇÃO (WHILE)
        

        // 15. Contagem Regressiva
        echo "<div class='exercicio'>";
        echo "<h3>15. Contagem Regressiva de 10 até 1 (While)</h3>";
        echo "<div class='resultado'>";
        $contadorRegressivo = 10;
        while ($contadorRegressivo >= 1) {
            echo "<strong>$contadorRegressivo</strong> ";
            $contadorRegressivo--;
        }
        echo "</div>";
        echo "</div>";


        // LAÇOS DE REPETIÇÃO (WHILE)
        

        // 16. Soma até 100
        echo "<div class='exercicio'>";
        echo "<h3>16. Soma de todos os números de 1 até 100 (While)</h3>";
        $totalSoma = 0;
        $iterador = 1;
        while ($iterador <= 100) {
            $totalSoma += $iterador;
            $iterador++;
        }
        echo "<div class='resultado'>A soma acumulada de 1 a 100 é: <strong>$totalSoma</strong></div>";
        echo "</div>";



        // LAÇOS DE REPETIÇÃO (DO WHILE)
        

        // 17. Sorteio Simples
        echo "<div class='exercicio'>";
        echo "<h3>17. Sorteio Simples (Do While)</h3>";
        $tentativas = 0;
        echo "<p>Números sorteados na sequência: ";
        do {
            $sorteio = rand(1, 10);
            echo "<code>$sorteio</code> ";
            $tentativas++;
        } while ($sorteio != 5);
        echo "</p>";
        echo "<div class='resultado'>O número 5 foi sorteado! Total de tentativas necessárias: <strong>$tentativas</strong></div>";
        echo "</div>";



        // ARRAYS (VETORES)
        

        // 18. Lista de Frutas
        echo "<div class='exercicio'>";
        echo "<h3>18. Lista de Frutas (Foreach)</h3>";
        $frutas = ["Morango", "Banana", "Abacaxi", "Uva", "Manga"];
        echo "<div class='resultado'>";
        echo "<ul>";
        foreach ($frutas as $fruta) {
            echo "<li><strong>$fruta</strong></li>";
        }
        echo "</ul>";
        echo "</div>";
        echo "</div>";

        // 19. Soma de Array
        echo "<div class='exercicio'>";
        echo "<h3>19. Soma dos Elementos em Array</h3>";
        $valoresArray = [10, 20, 30, 40, 50];
        $somaElementos = array_sum($valoresArray);
        echo "<p>Elementos salvos no array: <code>" . implode(", ", $valoresArray) . "</code></p>";
        echo "<div class='resultado'>A soma de todos os itens do array é: <strong>$somaElementos</strong></div>";
        echo "</div>";

        // 20. Array Associativo
        echo "<div class='exercicio'>";
        echo "<h3>20. Array Associativo</h3>";
        $aluno = [
            "nome" => "Wesley Minto",
            "idade" => 20,
            "curso" => "TI"
        ];
        echo "<div class='resultado'>";
        echo "Nome: <strong>" . $aluno['nome'] . "</strong><br>";
        echo "Idade: <strong>" . $aluno['idade'] . " anos</strong><br>";
        echo "Curso: <strong>" . $aluno['curso'] . "</strong>";
        echo "</div>";
        echo "</div>";
        ?>
    </div>

</body>

</html>
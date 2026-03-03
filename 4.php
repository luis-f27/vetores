

<?php

            $alunos = [
    ["nome" => "Ana", "nota" => 8],

      ["nome" => "Bruno", "nota" => 7.5],
    ["nome" => "Carlos", "nota" => 9]
];


$total = 0;

$maiorNota = -1;

$nomeMaior = "";

foreach ($alunos as $aluno) {

    $total += $aluno["nota"];
    if ($aluno["nota"] > $maiorNota) {
        
    $maiorNota = $aluno["nota"];
        $nomeMaior = $aluno["nome"];
    }
}
             echo "Média: " . ($total / count($alunos)) . "<br>";
           
             echo "Maior nota: $nomeMaior ($maiorNota) <br>";
 

$cadastro = [
    ["nome" => "Ana maria", "idade" => 20, "email" => "anamaria@email.com"],
    ["nome" => "Bruno ", "idade" => 22, "email" => "bruno@email.com"],
    ["nome" => "Carlos", "idade" => 19, "email" => "carlos@email.com"]
];
?>
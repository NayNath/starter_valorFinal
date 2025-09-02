<?php
$start = filter_input(INPUT_GET,"start", FILTER_VALIDATE_INT);
$valorFim = filter_input(INPUT_GET,"valorFim", FILTER_VALIDATE_INT);
$passos = filter_input(INPUT_GET,"passos", FILTER_VALIDATE_INT);
$mensagem = "";

$i = $start;
$mensagem .= "<li>". $i. " => INÍCIO</li>";

for($i = $start+$passos; $i <= $valorFim-$passos; $i+=$passos){
        $mensagem .= "<li>".$i."</li>";
}

$mensagem .= "<li>". $i. " => FIM</li>";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <ul id="resultado">
        <?php echo $mensagem; ?>
    </ul>
</body>
</html>
<?php
    //Logica do processamento
    $usuario = isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : "visitante";
    $horaAtual = date("H:i");
    $diaSemana = date("l");

    //Array de dados simulando um banco de dados
    $materiais = [
        "001" => "RED DEAD REDEMPITON 2 - R$49.99 | 33%OFF",
        "002" => "HALF-LIFE - R$30.00 | 50%OFF",
        "003" => "RESIDENT EVIL 9: REQUIM - R$60.45 | 20%OFF"
    ];

    $temaSelecionado = isset($_GET['tema']) ? $_GET['tema'] : null;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina Dinamica</title>
    <style>
        body { font-family: sans-serif; line-height 1.6; padding: 20px; background: #C0C0C0; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1)}
        .btn { display: inline-block; padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .destaque { color: #d9534f; font-weight: bold; }
    </style>
</head>
<body>
    <header style="display: flex; justify-content: center; align-items: center; text-align: center; height: 100px; flex-direction: column;">
        <h1>STEAM</h1>
        <div class="card" style="margin-top: 200px;">
            <h1>Olá <?php echo $usuario; ?></h1>
            <p>Hoje é <span class="destaque"><?php echo $diaSemana; ?>, e agora são <?php echo $horaAtual; ?></p>

            <hr>

            <h3>Jogos em promoção: </h3>
            <nav>
                <a href="?tema=001&nome=<?php echo $usuario; ?>" class="btn">RED DEAD REDEMPITION 2</a>
                <a href="?tema=002&nome=<?php echo $usuario; ?>" class="btn">HALF-LIFE</a>
                <a href="?tema=003&nome=<?php echo $usuario; ?>" class="btn">RESIDENT EVIL 9: REQUIM</a>
            </nav>

            <section style="margin-top: 20px">
                <?php if ($temaSelecionado && array_key_exists($temaSelecionado, $materiais)): ?>
                    <h2> Jogo (id): <?php echo $temaSelecionado; ?>
                    <p><?php echo  $materiais[$temaSelecionado]; ?>
                <?php else: ?>
                    <p>Selecione um tema acima para carregar as informacoes</p>
                <?php endif; ?>        
            </section>
        </div>    
    </header>   
</body>
</html>
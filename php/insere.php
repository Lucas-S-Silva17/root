<?php
require_once '../dompdf/autoload.inc.php';
include 'conecta.php';



header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding("UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // IDENTIFICAÇÃO ---------------------------------------------------------------------------------------------------------------
    $nome_avaliado = $_POST['nome'];
    $rm_avaliado = $_POST['rm'];
    $idade_avaliado = $_POST['idade'];
    $sexo_avaliado = $_POST['sex'];
    $data_avaliacao = $data_avaliacao = date('Y-m-d', strtotime($_POST['data']));
    ;
    $serie_avaliado = $_POST['serie'];
    // ANALISE DE FREQUENCIA CARDIACA E PRESSAO ARTERIAL --------------------------------------------------------------------------------
    $frequencia_avaliado = $_POST['FC'];
    $pressao_avaliado = $_POST['PA'];
    // ANAMNESE (Pessoal) ----------------------------------------------------------------------------------------------------------------
    $doenca_cardiaca_p = $_POST['doecorP'];
    $hipertensao_p = $_POST['hiptenP'];
    $dores_articulares_p = $_POST['dorartP'];
    $dores_coluna_p = $_POST['doecolP'];
    $fraturas = $_POST['frat'];
    // ANAMNESE (Familiar) ----------------------------------------------------------------------------------------------------------------
    $doenca_cardiaca_f = $_POST['doecorF'];
    $hipertensao_f = $_POST['hiptenF'];
    $dores_articulares_f = $_POST['dorartF'];
    $dores_coluna_f = $_POST['doecolF'];
    // ANAMNESE (Hábito de vida) ----------------------------------------------------------------------------------------------------------------
    $fumante = $_POST['fuma'];
    $ex_fumante = $_POST['Xfuma'];
    $prat_atv_fisicas = $_POST['prat'];
    $atv_fisicas_praticadas = $_POST['ativs'];
    // IMC --------------------------------------------------------------------------------------------------------------------------------
    $peso = $_POST['kg'];
    $altura = $_POST['cmh'];
    // RCQ --------------------------------------------------------------------------------------------------------------------------------
    $cintura = $_POST['cmc'];
    $quadril = $_POST['cmq'];
    // AVALIAÇÃO DE APTIDÃO FÍSICA (Flexibilidade) --------------------------------------------------------------------------------------------------------------------------------
    $tentativa_1 = $_POST['tnt1'];
    $tentativa_2 = $_POST['tnt2'];
    // AVALIAÇÃO DE APTIDÃO FÍSICA (Inferiores) --------------------------------------------------------------------------------------------------------------------------------
    $impulsao_horizontal = $_POST['tih'];
    $impulsao_vertical = $_POST['tiv'];
    // AVALIAÇÃO DE APTIDÃO FÍSICA (Tronco-abdominal) --------------------------------------------------------------------------------------------------------------------------------
    $abdominais_p_minuto = $_POST['apm'];
    // AVALIAÇÃO DE APTIDÃO FÍSICA (Superiores) --------------------------------------------------------------------------------------------------------------------------------
    $flexoes_p_minuto = $_POST['fpm'];
}

// RESULTADOS --------------------------------------------------------------------------------------------------------------------------------
$imc = number_format($peso / (($altura * $altura) / 10000), 2);
$rcq = number_format($cintura / $quadril, 2);

// CLASSIFICAÇÕES --------------------------------------------------------------------------------------------------------------------------------
$imc_classificacao = "";
$rcq_classificacao = "";
$flexibilidade_classificacao = "";
$impulsao_classificacao = "";
$abdominal_classificacao = "";
$superiores_classificacao = "";

// CLASSIFICAÇÃO IMC --------------------------------------------------------------------------------------------------------------------------------
if ($imc < 18.5) {
    $imc_classificacao = "Abaixo do peso, tome mais cuidado com a sua saúde! Procure um nutricionista e tente comer mais um pouco para ganhar mais massa.";
} else if ($imc >= 18.5 && $imc < 25) {
    $imc_classificacao = "Peso normal, você está com um peso saudável, continue assim! Tenha uma alimentação saudável e pratique atividades físicas!";
} else if ($imc >= 25 && $imc < 30) {
    $imc_classificacao = "Sobrepeso, tome mais cuidado com a sua saúde! Consulte um especialista antes de qualquer coisa, o IMC não é o melhor indicador de obesidade.";
} else if ($imc >= 30 && $imc < 35) {
    $imc_classificacao = "Obesidade grau I, tome mais cuidado com a sua saúde! Consulte um especialista antes de tomar qualquer atitudade, o IMC não leva em conta o cenário, sempre pratique atividades físicas regularmente.";
} else if ($imc >= 35 && $imc < 40) {
    $imc_classificacao = "Obesidade grau II, tome mais cuidado com a sua saúde! Consulte um especialista antes de tomar qualquer atitudade, o IMC não leva em conta o cenário, sempre pratique atividades físicas regularmente.";
} else {
    $imc_classificacao = "Obesidade grau III ou mórbida, tome bastante cuidado com a sua saúde! Por favor, consulte um especialista o mais rápido possível, este nível de IMC é preocupante. Pratique atividades físicas regularmente!";
}

// CLASSIFICAÇÃO RCQ --------------------------------------------------------------------------------------------------------------------------------
if ($sexo_avaliado == "F") {
    if ($rcq < 0.80) {
        $rcq_classificacao = "Baixo risco de doenças cardiovasculares, continue assim! Tenha uma alimentação saudável e pratique atividades físicas!";
    } else if ($rcq >= 0.80 && $rcq < 0.85) {
        $rcq_classificacao = "Risco moderado de doenças cardiovasculares, tome mais cuidado com a sua saúde! Tenha uma alimentação saudável e pratique atividades físicas!";
    } else {
        $rcq_classificacao = "Alto risco de doenças cardiovasculares, tome bastante cuidado com a sua saúde! Por favor, consulte um especialista se possível. Tenha uma alimentação saudável e pratique atividades físicas regularmente!";
    }
}

if ($sexo_avaliado == "M") {
    if ($rcq < 0.90) {
        $rcq_classificacao = "Baixo risco de doenças cardiovasculares, continue assim! Tenha uma alimentação saudável e pratique atividades físicas!";
    } else if ($rcq >= 0.90 && $rcq <= 1.00) {
        $rcq_classificacao = "Risco moderado de doenças cardiovasculares, tome mais cuidado com a sua saúde! Tenha uma alimentação saudável e pratique atividades físicas!";
    } else {
        $rcq_classificacao = "Alto risco de doenças cardiovasculares, tome bastante cuidado com a sua saúde! Por favor, consulte um especialista se possível. Tenha uma alimentação saudável e pratique atividades físicas regularmente!";
    }
}

// Classificação tronco-abdominal -------------------------------------------------------------------------------------------------------------
$faixa_etaria = "";
$ba_media_ta = 0;
$media_ta = 0;
$ac_media_ta = 0;
$excelente_ta = 0;
// MASCULINO ----------------------------------------------
if ($sexo_avaliado == "M") {
    // Definir as médias de acordo com a faixa etária.
    if ($idade_avaliado >= 15 && $idade_avaliado <= 19) {
        $ba_media_ta = 33;
        $media_ta = 38;
        $ac_media_ta = 42;
        $excelente_ta = 48;
        $faixa_etaria = "15-19";
    } elseif ($idade_avaliado >= 20 && $idade_avaliado <= 29) {
        $ba_media_ta = 29;
        $media_ta = 33;
        $ac_media_ta = 37;
        $excelente_ta = 43;
        $faixa_etaria = "20-29";
    } elseif ($idade_avaliado >= 30 && $idade_avaliado <= 39) {
        $ba_media_ta = 22;
        $media_ta = 27;
        $ac_media_ta = 31;
        $excelente_ta = 36;
        $faixa_etaria = "30-39";
    } elseif ($idade_avaliado >= 40 && $idade_avaliado <= 49) {
        $ba_media_ta = 17;
        $media_ta = 22;
        $ac_media_ta = 26;
        $excelente_ta = 31;
        $faixa_etaria = "40-49";
    } elseif ($idade_avaliado >= 50 && $idade_avaliado <= 59) {
        $ba_media_ta = 13;
        $media_ta = 18;
        $ac_media_ta = 22;
        $excelente_ta = 26;
        $faixa_etaria = "50-59";
    } elseif ($idade_avaliado >= 60) {
        $ba_media_ta = 7;
        $media_ta = 12;
        $ac_media_ta = 17;
        $excelente_ta = 23;
        $faixa_etaria = "60 ou mais";
    }
}
// FEMININO -----------------------------------------------
if ($sexo_avaliado == "F") {
    // Definir as médias de acordo com a faixa etária.
    if ($idade_avaliado >= 15 && $idade_avaliado <= 19) {
        $ba_media_ta = 27;
        $media_ta = 32;
        $ac_media_ta = 36;
        $excelente_ta = 42;
        $faixa_etaria = "15-19";
    } elseif ($idade_avaliado >= 20 && $idade_avaliado <= 29) {
        $ba_media_ta = 21;
        $media_ta = 25;
        $ac_media_ta = 31;
        $excelente_ta = 36;
        $faixa_etaria = "20-29";
    } elseif ($idade_avaliado >= 30 && $idade_avaliado <= 39) {
        $ba_media_ta = 15;
        $media_ta = 20;
        $ac_media_ta = 24;
        $excelente_ta = 29;
        $faixa_etaria = "30-39";
    } elseif ($idade_avaliado >= 40 && $idade_avaliado <= 49) {
        $ba_media_ta = 7;
        $media_ta = 15;
        $ac_media_ta = 20;
        $excelente_ta = 25;
        $faixa_etaria = "40-49";
    } elseif ($idade_avaliado >= 50 && $idade_avaliado <= 59) {
        $ba_media_ta = 3;
        $media_ta = 5;
        $ac_media_ta = 12;
        $excelente_ta = 19;
        $faixa_etaria = "50-59";
    } elseif ($idade_avaliado >= 60) {
        $ba_media_ta = 2;
        $media_ta = 4;
        $ac_media_ta = 12;
        $excelente_ta = 16;
        $faixa_etaria = "60 ou mais";
    }
}

// CALCULAR A CLASSIFICAÇÃO DE ACORDO COM AS MÉDIAS ATRIBUIDAS
if ($abdominais_p_minuto < $ba_media_ta) {
    $abdominal_classificacao = "Ruim";
} elseif ($abdominais_p_minuto >= $ba_media_ta && $abdominais_p_minuto < $media_ta) {
    $abdominal_classificacao = "Abaixo da média";
} elseif ($abdominais_p_minuto >= $media_ta && $abdominais_p_minuto < $ac_media_ta) {
    $abdominal_classificacao = "Média";
} elseif ($abdominais_p_minuto >= $ac_media_ta && $abdominais_p_minuto < $excelente_ta) {
    $abdominal_classificacao = "Acima da média";
} elseif ($abdominais_p_minuto >= $excelente_ta) {
    $abdominal_classificacao = "Excelente";
}


// AVALIAÇÃO MEMBROS SUPERIORES -----------------------------------------------------------------------------------------------------------
$ba_media_ms = 0;
$media_ms = 0;
$ac_media_ms = 0;
$excelente_ms = 0;

// MASCULINO ----------------------------------------------
if ($sexo_avaliado == "M") {
    // Definir as médias de acordo com a faixa etária.
    if ($idade_avaliado >= 15 && $idade_avaliado <= 19) {
        $ba_media_ms = 18;
        $media_ms = 23;
        $ac_media_ms = 29;
        $excelente_ms = 39;
    } elseif ($idade_avaliado >= 20 && $idade_avaliado <= 29) {
        $ba_media_ms = 17;
        $media_ms = 22;
        $ac_media_ms = 29;
        $excelente_ms = 36;
    } elseif ($idade_avaliado >= 30 && $idade_avaliado <= 39) {
        $ba_media_ms = 18;
        $media_ms = 17;
        $ac_media_ms = 22;
        $excelente_ms = 30;
    } elseif ($idade_avaliado >= 40 && $idade_avaliado <= 49) {
        $ba_media_ms = 10;
        $media_ms = 13;
        $ac_media_ms = 17;
        $excelente_ms = 22;
    } elseif ($idade_avaliado >= 50 && $idade_avaliado <= 59) {
        $ba_media_ms = 7;
        $media_ms = 10;
        $ac_media_ms = 13;
        $excelente_ms = 21;
    } elseif ($idade_avaliado >= 60) {
        $ba_media_ms = 5;
        $media_ms = 8;
        $ac_media_ms = 11;
        $excelente_ms = 18;
    }
}
// FEMININO -----------------------------------------------
if ($sexo_avaliado == "F") {
    // Definir as médias de acordo com a faixa etária.
    if ($idade_avaliado >= 15 && $idade_avaliado <= 19) {
        $ba_media_ms = 12;
        $media_ms = 18;
        $ac_media_ms = 25;
        $excelente_ms = 33;
    } elseif ($idade_avaliado >= 20 && $idade_avaliado <= 29) {
        $ba_media_ms = 10;
        $media_ms = 15;
        $ac_media_ms = 21;
        $excelente_ms = 30;

    } elseif ($idade_avaliado >= 30 && $idade_avaliado <= 39) {
        $ba_media_ms = 8;
        $media_ms = 13;
        $ac_media_ms = 20;
        $excelente_ms = 27;
    } elseif ($idade_avaliado >= 40 && $idade_avaliado <= 49) {
        $ba_media_ms = 5;
        $media_ms = 11;
        $ac_media_ms = 15;
        $excelente_ms = 24;
    } elseif ($idade_avaliado >= 50 && $idade_avaliado <= 59) {
        $ba_media_ms = 2;
        $media_ms = 7;
        $ac_media_ms = 11;
        $excelente_ms = 21;
    } elseif ($idade_avaliado >= 60) {
        $ba_media_ms = 1;
        $media_ms = 5;
        $ac_media_ms = 12;
        $excelente_ms = 17;
    }
}

// CALCULAR A CLASSIFICAÇÃO DE ACORDO COM AS MÉDIAS ATRIBUIDAS
if ($flexoes_p_minuto < $ba_media_ms) {
    $superiores_classificacao = "Ruim";
} elseif ($flexoes_p_minuto >= $ba_media_ms && $flexoes_p_minuto < $media_ms) {
    $superiores_classificacao = "Abaixo da média";
} elseif ($flexoes_p_minuto >= $media_ms && $flexoes_p_minuto < $ac_media_ms) {
    $superiores_classificacao = "Média";
} elseif ($flexoes_p_minuto >= $ac_media_ms && $flexoes_p_minuto < $excelente_ms) {
    $superiores_classificacao = "Acima da média";
} elseif ($flexoes_p_minuto >= $excelente_ms) {
    $superiores_classificacao = "Excelente";
}


// INSERÇÃO --------------------------------------------------------------------------------------------------------------------------------
// IDENTIFICAÇÃO ---------------------------------------------------------------------------------------------------------------
$stmt_ident = $PDO->prepare("INSERT INTO `tb_identificacao`(`cd_rm`, `qt_idade`, `nm_avaliado`, `sg_sexo`, `dt_avaliacao`, `sg_serie`) VALUES (?, ?, ?, ?, ?, ?)");
$stmt_ident->execute([$rm_avaliado, $idade_avaliado, $nome_avaliado, $sexo_avaliado, $data_avaliacao, $serie_avaliado]);
// ANALISE DE FREQUENCIA CARDIACA E PRESSAO ARTERIAL --------------------------------------------------------------------------------
$stmt_analise_fp = $PDO->prepare("INSERT INTO `tb_analise_frequencia_pressao`(`cd_rm`, `qt_frequencia_cardiaca`, `qt_pressao_arterial`) VALUES (?, ?, ?)");
$stmt_analise_fp->execute([$rm_avaliado, $frequencia_avaliado, $pressao_avaliado]);
// ANAMNESE ----------------------------------------------------------------------------------------------------------------
$stmt_anamnese = $PDO->prepare("INSERT INTO `tb_anamnese`(`cd_rm`, `ic_doenca_coracao`, `ic_hipertensao`, `ic_dores_articulares`, `ic_dores_coluna`, `ic_fraturas`, `ic_familar_doenca_coracao`, `ic_familiar_hipertensao`, `ic_familiar_dores_articulares`, `ic_familiar_dores_coluna`, `ic_fumante`, `ic_ex_fumante`, `ic_pratica_atividades`, `ds_atividades_fisicas`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt_anamnese->execute([$rm_avaliado, $doenca_cardiaca_p, $hipertensao_p, $dores_articulares_p, $dores_coluna_p, $fraturas, $doenca_cardiaca_f, $hipertensao_f, $dores_articulares_f, $dores_coluna_f, $fumante, $ex_fumante, $prat_atv_fisicas, $atv_fisicas_praticadas]);
// IMC --------------------------------------------------------------------------------------------------------------------------------
$stmt_imc = $PDO->prepare("INSERT INTO `tb_imc`(`cd_rm`, `qt_peso`, `qt_altura`, `qt_resultado`, `ds_imc_classificacao`) VALUES (?, ?, ?, ?, ?)");
$stmt_imc->execute([$rm_avaliado, $peso, $altura, $imc, $imc_classificacao]);
// RCQ --------------------------------------------------------------------------------------------------------------------------------
$stmt_rcq = $PDO->prepare("INSERT INTO `tb_rcq`(`cd_rm`, `qt_cintura`, `qt_quadril`, `qt_resultado`, `ds_rcq_classificacao`) VALUES (?, ?, ?, ?, ?)");
$stmt_rcq->execute([$rm_avaliado, $cintura, $quadril, $rcq, $rcq_classificacao]);
// AVALIAÇÃO DE APTIDÃO FÍSICA -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
$stmt_avaliacao_fisica = $PDO->prepare("INSERT INTO `tb_avaliacao_aptidao_fisica`(`cd_rm`, `qt_flexibilidade_tentativa1`, `qt_flexibilidade_tentativa2`, `ds_flexibilidade_classificacao`, `qt_impulsao_horizontal`, `qt_impulsao_vertical`, `ds_impulsao_classificacao`, `qt_abdominais_por_minuto`, `ds_abdominal_classificacao`, `qt_flexoes_por_minuto`, `ds_superiores_classificacao`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt_avaliacao_fisica->execute([$rm_avaliado, $tentativa_1, $tentativa_2, $flexibilidade_classificacao, $impulsao_horizontal, $impulsao_vertical, $impulsao_classificacao, $abdominais_p_minuto, $abdominal_classificacao, $flexoes_p_minuto, $superiores_classificacao]);

use Dompdf\Dompdf;
$dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);

if (!empty($dados['btn-gerar'])) {

    $conteudo_pdf = "
<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Avaliação Física</title>
</head>
<style>
body {
    font-family: Arial, sans-serif;
    font-size: 12px;
    color: #333;
    display: flex;
    flex-direction:column;
}
    h1 {
        color: #2c3e50;
       font-size: 18px;
    }
        h2 {
        color: #2c3e50;
       font-size: 16px;
    }
       div {
        display: flex;
        padding-left: 20px;
        flex-direction:column;

}
</style>

<body>
    <h1 align='center'>AVALIAÇÃO FÍSICA RELACIONADA À SAÚDE</h1>
    <hr>
        <table width='100%'>

    <tr>
        <td><b>Nome:</b> {$dados['nome']}</td>
        <td><b>Data:</b> {$dados['data']}</td>
    </tr>

    <tr>
        <td><b>RM:</b> {$dados['rm']}</td>
        <td><b>Frequência Cardíaca:</b> {$dados['FC']}</td>
    </tr>

    <tr>
        <td><b>Idade:</b> {$dados['idade']}</td>
        <td><b>Pressão Arterial:</b> {$dados['PA']}</td>
    </tr>
    
</table> 
<hr>
        <h1 align='center'>ANAMNESE</h1>
        <h2><b>Histórico Pessoal:</b></h2>

<table width='100%'>

    <tr>
        <td><b>Doenças de Coração:</b> {$dados['doecorP']}</td>
        <td><b>Dores na Coluna:</b> {$dados['doecolP']}</td>
    </tr>

    <tr>
        <td><b>Hipertensão:</b> {$dados['hiptenP']}</td>
        <td><b>Fraturas:</b> {$dados['frat']}</td>
    </tr>

    <tr>
        <td><b>Dores Articulares:</b> {$dados['dorartP']}</td>
        <td></td>
    </tr>

</table>
        <hr>
<h2><b>Histórico Familiar:</b></h2>

<table width='100%'>
    <tr>
        <td><b>Doenças de Coração:</b> {$dados['doecorF']}</td>
        <td><b>Dores na Coluna:</b> {$dados['doecolF']}</td>
    </tr>

    <tr>
        <td><b>Hipertensão:</b> {$dados['hiptenF']}</td>
        <td></td>
    </tr>

    <tr>
        <td><b>Dores Articulares:</b> {$dados['dorartF']}</td>
        <td></td>
    </tr>

</table>
        <hr>
<h2><b>Hábitos:</b></h2>

<table width='100%'>

    <tr>
        <td><b>Fumante:</b> {$dados['fuma']}</td>
        <td><b>Ex-Fumante:</b> {$dados['Xfuma']}</td>
    </tr>

    <tr>
        <td><b>Pratica Atividades Físicas:</b> {$dados['prat']}</td>
        <td><b>Quais?</b> {$dados['ativs']}</td>
    </tr>

</table>

<hr>
        <b>IMC: Índice de Massa Corporal:</b><br>
        Peso: $imc_classificacao <br><br>

        <b>RCQ: Relação Cintura/Quadril:</b> O RCQ é a relação entre cintura e quadril, usada para avaliar o acúmulo de
        gordura na região abdominal e o risco de doenças cardíacas.<br>
        Cintura: $rcq_classificacao <br><br>
        <hr>

        <h1 align='center'>AVALIAÇÃO DA APTIDÃO FÍSICA</h1>
        <b>Teste de flexibilidade:</b>Este teste avalia a flexibilidade do tronco e dos membros inferiores. Alongamentos
        e exercícios adequados ajudam a melhorar a flexibilidade e prevenir lesões.<br>
        1a tentativa: {$dados['tnt1']} cm <br>
        2a tentativa: {$dados['tnt2']} cm <br><br>
        <hr>

        <b>MEMBROS INFERIORES</b><br><br>
        <b>TESTE DE IMPULSÃO HORIZONTAL:</b> {$dados['tih']} cm <br>
        Objetivo: Avaliar a potência dos membros inferiores no plano horizontal. <br><br>
        <b>TESTE DE IMPULSÃO VERTICAL:</b> {$dados['tiv']} cm <br>
        Objetivo: Avaliar a potência dos membros inferiores no plano vertical. <br><br>
        <hr>
        <b>TESTE DE FORÇA TRONCO-ABDOMINAL:</b> Este teste avalia a força e resistência abdominal, importantes para
        manter a postura e prevenir dores e problemas posturais. <br><br>

        Abdominais por minuto: $abdominal_classificacao <br><br>
        <hr>
        <b>TESTE DE FORÇA DOS MEMBROS SUPERIORES:</b> Este teste avalia a força e resistência dos membros superiores,
        servindo como referência para acompanhar a evolução física. <br><br>

        Flexões por minuto: $superiores_classificacao <br><br>
</body>

</html>
    ";

    $dompdf = new Dompdf();

    $dompdf->loadHtml($conteudo_pdf);

    $dompdf->setPaper('A4', 'portrait');

    $dompdf->render();

    $output = $dompdf->output();

    $nome_arquivo = "ficha_" . $dados['rm'] . "_" . $dados['serie'] . ".pdf";

    $caminho = "../pdfs/" . $nome_arquivo;


    file_put_contents($caminho, $output);
    $dompdf->stream("arquivo.pdf", ["Attachment" => false]);

} else {

    header("Location: form.html");

}
?>
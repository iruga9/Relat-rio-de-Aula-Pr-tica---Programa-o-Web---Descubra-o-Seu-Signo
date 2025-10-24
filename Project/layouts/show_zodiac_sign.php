<?php include('header.php'); ?>

<?php
$data_nascimento = $_POST['data_nascimento'] ?? null;

if (!$data_nascimento) {
    echo '<div class="alert alert-danger">Data de nascimento não fornecida.</div>';
    include('footer.php');
    exit;
}

$hoje = new DateTime();
$data_nasc_dt = new DateTime($data_nascimento);
$idade = $hoje->diff($data_nasc_dt)->y;

if ($idade < 0 || $idade > 120) {
    echo '<div class="alert alert-danger">Data de nascimento inválida. Insira uma idade entre 0 e 120 anos.</div>';
    include('footer.php');
    exit;
}

$xml_file = "signos.xml";
if (!file_exists($xml_file)) {
    echo '<div class="alert alert-danger">Arquivo de signos não encontrado.</div>';
    include('footer.php');
    exit;
}

$signos = simplexml_load_file($xml_file);
$signo_usuario = null;

// Converte a data do usuário para ano fixo 2000
$user_date_fixed = new DateTime('2000-' . $data_nasc_dt->format('m-d'));

function transformarData($data) {
    list($dia, $mes) = explode('/', $data);
    return DateTime::createFromFormat('Y-m-d', "2000-$mes-$dia");
}

foreach ($signos->signo as $signo) {
    $inicio = transformarData($signo->dataInicio);
    $fim = transformarData($signo->dataFim);

    // Ajuste para signos que atravessam o ano (Capricórnio, Aquário)
    if ($inicio > $fim) {
        // Se a data do usuário for menor ou igual ao fim, considere como ano seguinte
        if ($user_date_fixed <= $fim) {
            $user_date_fixed->modify('+1 year');
        }
        $fim->modify('+1 year');
    }

    if ($user_date_fixed >= $inicio && $user_date_fixed <= $fim) {
        $signo_usuario = $signo;
        break;
    }
}

// Função para gerar classes CSS
function slugify($text) {
    $text = strtolower($text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('/[^a-z]/', '', $text);
    return $text;
}
?>

<?php if ($signo_usuario): ?>
<div class="result-container signo-<?= slugify($signo_usuario->signoNome) ?>">
    <h2><?= htmlspecialchars($signo_usuario->signoNome) ?></h2>
    <p><?= htmlspecialchars($signo_usuario->descricao) ?></p>
</div>
<?php else: ?>
<div class="result-container">
    <p>Não foi possível identificar o signo.</p>
    <br>
    <a href="index.php" class="btn-back">Voltar</a>
</div>
<?php endif; ?>

<?php include('footer.php'); ?>

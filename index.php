<?php
abstract class Pessoa {
    public $nome;
    public $cpf;

    public function __construct($nome, $cpf) {
        $this->nome = $nome;
        $this->cpf = $cpf;
    }
}

class Funcionario extends Pessoa {
    public $funcao;
    public $salario;

    public function __construct($nome, $cpf, $funcao, $salario) {
        parent::__construct($nome, $cpf);
        $this->funcao = $funcao;
        $this->salario = $salario;
    }
}

class Professor extends Funcionario {}
class Servidor extends Funcionario {}

class Estudante extends Pessoa {
    public $curso;

    public function __construct($nome, $cpf, $curso) {
        parent::__construct($nome, $cpf);
        $this->curso = $curso;
    }
}

class Visitante extends Pessoa {}

session_start();
if (!isset($_SESSION['frequentadores'])) {
    $_SESSION['frequentadores'] = [];
}

if (isset($_GET['remover'])) {
    $id = $_GET['remover'];
    unset($_SESSION['frequentadores'][$id]);
    $_SESSION['frequentadores'] = array_values($_SESSION['frequentadores']);
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $tipo = $_POST['tipo'];

    if ($tipo == 'estudante') {
        $_SESSION['frequentadores'][] = new Estudante($nome, $cpf, $_POST['curso']);
    } elseif ($tipo == 'professor') {
        $_SESSION['frequentadores'][] = new Professor($nome, $cpf, $_POST['funcao'], $_POST['salario']);
    } elseif ($tipo == 'servidor') {
        $_SESSION['frequentadores'][] = new Servidor($nome, $cpf, $_POST['funcao'], $_POST['salario']);
    } elseif ($tipo == 'visitante') {
        $_SESSION['frequentadores'][] = new Visitante($nome, $cpf);
    }
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Trabalho POO - IFTO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
    <img src="https://www.ifto.edu.br/imagens/identidade-visual/marca-ifto-assinatura-1.png/@@images/95dbd7f8-127a-4b60-a8dd-7fe49ff97cae.png" alt="IFTO" class="logo">
    <h1>Controle de Acesso IFTO</h1>
    </header>

    <div class="form-cadastro">
        <form method="POST">
            <div class="form-group">
                <label>Nome:</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>CPF:</label>
                <input type="text" name="cpf" required>
            </div>
            <div class="form-group">
                <label>Tipo de Vínculo:</label>
                <select name="tipo" id="tipo" onchange="mudarFormulario()" required>
                    <option value="">Selecione...</option>
                    <option value="estudante">Estudante</option>
                    <option value="professor">Professor</option>
                    <option value="servidor">Servidor</option>
                    <option value="visitante">Visitante</option>
                </select>
            </div>

            <div id="divCurso" class="campos-extras">
                <label>Curso:</label>
                <select name="curso">
                    <option value="Sistemas de Informação">Sistemas de Informação</option>
                    <option value="Matemática">Matemática</option>
                    <option value="Química">Química</option>
                    <option value="Administração">Administração</option>
                </select>
            </div>

            <div id="divFunc" class="campos-extras">
                <label>Função:</label>
                <input type="text" name="funcao">
                <label>Salário:</label>
                <input type="number" step="0.01" name="salario">
            </div>

            <button type="submit">Cadastrar</button>
        </form>
    </div>

    <div class="grid">
        <?php foreach ($_SESSION['frequentadores'] as $i => $f): ?>
            <?php 
                $classe = strtolower(get_class($f));
                $estilo = ($f instanceof Visitante) ? 'visitante' : '';
            ?>
            <div class="card <?= $estilo ?>">
                <h3><?= $f->nome ?></h3>
                <p><strong>CPF:</strong> <?= $f->cpf ?></p>

                <?php if ($f instanceof Estudante): ?>
                    <p><strong>Curso:</strong> <?= $f->curso ?></p>
                <?php elseif ($f instanceof Funcionario): ?>
                    <p><strong>Função:</strong> <?= $f->funcao ?></p>
                    <p><strong>Salário:</strong> R$ <?= number_format($f->salario, 2, ',', '.') ?></p>
                <?php endif; ?>

                <span class="badge"><?= $classe ?></span><br>
                <a href="?remover=<?= $i ?>" class="btn-excluir">Remover</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function mudarFormulario() {
        var tipo = document.getElementById('tipo').value;
        document.getElementById('divCurso').style.display = (tipo == 'estudante') ? 'block' : 'none';
        document.getElementById('divFunc').style.display = (tipo == 'professor' || tipo == 'servidor') ? 'block' : 'none';
    }
</script>

</body>
</html>
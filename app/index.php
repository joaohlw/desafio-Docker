<?php
$host = 'db';
$user = 'root';
$password = 'root123';
$database = 'cadastro';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$conn->query("CREATE TABLE IF NOT EXISTS pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    sobrenome VARCHAR(100),
    endereco TEXT
)");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $endereco = $_POST['endereco'];
    $conn->query("INSERT INTO pessoas (nome, sobrenome, endereco) VALUES ('$nome', '$sobrenome', '$endereco')");
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM pessoas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Cadastro de Pessoas</h1>
    
    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>
        
        <label>Sobrenome:</label>
        <input type="text" name="sobrenome" required>
        
        <label>Endereço:</label>
        <textarea name="endereco" required></textarea>
        
        <button type="submit">Salvar</button>
    </form>
    
    <h2>Lista de Cadastros</h2>
    <table>
        <tr><th>ID</th><th>Nome</th><th>Sobrenome</th><th>Endereço</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nome']; ?></td>
            <td><?php echo $row['sobrenome']; ?></td>
            <td><?php echo $row['endereco']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php $conn->close(); ?>

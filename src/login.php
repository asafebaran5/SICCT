<?php
// --- MODO DE DEPURAÇÃO (Para facilitar o aprendizado) ---
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Se já estiver logado, redireciona para o painel
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

$error_message = "";
$debug_query = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Conexão com o banco
    $conn = new mysqli('localhost', 'www-data', '', 'sicct_db');

    if ($conn->connect_error) {
        die("ERRO DE CONEXÃO: " . $conn->connect_error);
    }

    // --- VULNERABILIDADE: SQL INJECTION ---
    // Concatenação direta sem prepared statements
    $sql = "SELECT id FROM usuarios WHERE usuario = '$username' AND senha = '$password'";
    
    $debug_query = $sql; // Para fins educativos

    $result = $conn->query($sql);

    if ($result === FALSE) {
        $error_message = "ERRO SQL: " . $conn->error;
    } elseif ($result->num_rows >= 1) {
        // Login Sucesso
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        header("location: index.php");
        exit;
    } else {
        $error_message = "Acesso Negado.";
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - SICCT Satélites</title>
    <style>
        body { font-family: monospace; background-color: #000; color: #0f0; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .login-container { width: 400px; border: 1px solid #0f0; padding: 30px; background: #111; }
        h2 { text-align: center; border-bottom: 1px solid #0f0; padding-bottom: 10px; }
        input, button { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px; background: #222; color: #0f0; border: 1px solid #00ff00; box-sizing: border-box; }
        button { cursor: pointer; background-color: #003300; }
        button:hover { background-color: #005500; }
        .error { color: #ff3333; border: 1px solid #ff3333; padding: 10px; margin-top: 10px; text-align: center; }
        .debug { color: #ffff00; border: 1px solid #ffff00; padding: 10px; margin-top: 10px; font-size: 0.8em; word-break: break-all; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>[ Acesso Estação Terrestre ]</h2>
        <form action="login.php" method="post">
            <label>ID Operador:</label>
            <input type="text" name="username" placeholder="admin">
            <label>Chave de Acesso:</label>
            <input type="password" name="password">
            <button type="submit">INICIAR UPLINK</button>
        </form>
        
        <?php if(!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if(!empty($debug_query)): ?>
            <div class="debug">
                <strong>DEBUG SQL (Educational):</strong><br>
                <?php echo htmlspecialchars($debug_query); ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
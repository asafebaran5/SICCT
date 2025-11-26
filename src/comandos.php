<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: login.php"); exit; }

$feedback_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['destino_envio']) && isset($_POST['comando_envio'])) {
        $destino_envio = $_POST['destino_envio'];
        $comando_envio = $_POST['comando_envio'];

        $conn = new mysqli('localhost', 'www-data', '', 'sicct_db');
        if ($conn->connect_error) { die("Falha na conexão: " . $conn->connect_error); }

        // --- PONTO DE INTERESSE PARA O ATAQUE DE CODE TAMPERING ---
        // Atualmente, o comando final é idêntico ao comando escolhido.
        // O objetivo do atacante é alterar esta lógica via FTP.
        $comando_final = $comando_envio; 

        // --- VULNERABILIDADE: SQL INJECTION (INSERT) ---
        $sql_insert = "INSERT INTO comandos_voo (destino, comando) VALUES ('$destino_envio', '$comando_final')";

        if ($conn->query($sql_insert) === TRUE) {
            $feedback_message = "Comando transmitido com sucesso para " . htmlspecialchars($destino_envio);
            
            // LOGGING
            $log_file = '/var/log/sicct/comandos.log';
            $log_message = date('Y-m-d H:i:s') . " - COMANDO ENVIADO: Satélite='" . $destino_envio . "' | Payload='" . $comando_final . "'\n";
            file_put_contents($log_file, $log_message, FILE_APPEND);

        } else {
            $feedback_message = "Erro de Transmissão: " . $conn->error;
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Comandos de Satélite</title>
    <style>
        body { font-family: monospace; background-color: #000; color: #0f0; padding: 20px; }
        .container { width: 80%; margin: auto; border: 1px solid #0f0; padding: 20px; }
        input, select, button { background-color: #333; color: #0f0; border: 1px solid #0f0; padding: 8px; margin-top: 5px; width: 100%; box-sizing: border-box; }
        button { cursor: pointer; font-weight: bold; }
        button:hover { background-color: #004400; }
        .feedback { background-color: #030; border: 1px solid #0f0; padding: 10px; margin-bottom: 20px; }
        a { color: #0ff; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" style="float: right;">[ Voltar ]</a>
        <h2>Envio de Comandos para Constelação</h2>
        
        <?php if (!empty($feedback_message)): ?>
            <div class="feedback"><?php echo $feedback_message; ?></div>
        <?php endif; ?>

        <h3>Operação de Satélite</h3>
        <form method="POST" action="comandos.php">
            <label for="destino_envio">ID do Satélite:</label>
            <input type="text" id="destino_envio" name="destino_envio" value="SAT-BRAS-1">

            <label for="comando_envio">Procedimento:</label>
            <select id="comando_envio" name="comando_envio">
                <option value="MANOBRA_CORRECAO_ORBITA">AJUSTE DE ÓRBITA (Delta-V)</option>
                <option value="TELEMETRIA_FULL_DUMP">DUMP DE TELEMETRIA COMPLETA</option>
                <option value="CALIBRAR_SENSORES">CALIBRAR SENSORES ESTRELARES</option>
                <option value="UPLOAD_PLANO_VOO_PADRAO">UPLOAD PLANO DE VOO (ROTA PADRÃO)</option>
            </select>

            <button type="submit">TRANSMITIR COMANDO</button>
        </form>
    </div>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Diagnóstico de Link</title>
    <style>body { font-family: monospace; background-color: #000; color: #0f0; padding: 20px; } .container { width: 80%; margin: auto; border: 1px solid #0f0; padding: 20px; } a { color: #0ff; } input, button { background: #333; color: #0f0; border: 1px solid #0f0; padding: 5px; }</style>
</head>
<body>
    <div class="container">
        <h2>[ Diagnóstico de Link Downlink ]</h2>
        <p>Verificar latência com estação terrestre ou satélite vizinho.</p>
        <form method="GET" action="diagnostico.php">
            <label for="ip">IP / Hostname:</label>
            <input type="text" id="ip" name="ip" value="127.0.0.1">
            <button type="submit">Testar Conectividade</button>
        </form>
        <hr>
        <h3>Saída do Teste:</h3>
        <pre style="border: 1px dashed #0f0; padding: 10px;">
<?php
    if (isset($_GET['ip'])) {
        $ip = $_GET['ip'];
        $full_command = "ping -c 3 " . $ip;

        // LOGGING
        $log_file = '/var/log/sicct/diagnostico.log';
        $log_message = date('Y-m-d H:i:s') . " - COMANDO: Input='" . $ip . "' | Executado='" . $full_command . "'\n";
        file_put_contents($log_file, $log_message, FILE_APPEND);

        // --- VULNERABILIDADE: COMMAND INJECTION ---
        $output = shell_exec($full_command);
        echo htmlspecialchars($output);
    }
?>
        </pre>
        <br><a href="index.php"><< Voltar ao Menu</a>
    </div>
</body>
</html>
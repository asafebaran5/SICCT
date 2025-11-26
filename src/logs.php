<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Auditoria de Logs</title>
    <style>
        body { font-family: monospace; background-color: #000; color: #0f0; padding: 20px; }
        .container { width: 95%; margin: auto; border: 1px solid #0f0; padding: 20px; }
        h2, h3 { color: #0f0; border-bottom: 1px solid #333; }
        pre { background-color: #111; border: 1px solid #333; padding: 10px; white-space: pre-wrap; word-wrap: break-word; max-height: 300px; overflow-y: scroll; }
        a { color: #0ff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>[ Auditoria do Sistema e Logs ]</h2>
        <a href="index.php"><< Voltar ao Menu</a>
        <hr>

<?php
    $log_dir = '/var/log/sicct/';
    $visitor_ip = $_SERVER['REMOTE_ADDR'];

    // MODO ARQUIVO ÚNICO (Vulnerável a Path Traversal)
    if (isset($_GET['file'])) {
        $file = $_GET['file'];

        // LOGGING DA TENTATIVA
        $log_file_access = $log_dir . 'access_logs.log';
        $log_message = date('Y-m-d H:i:s') . " - LEITURA: Arquivo='" . $file . "' solicitado por " . $visitor_ip . "\n";
        file_put_contents($log_file_access, $log_message, FILE_APPEND);
        
        // --- VULNERABILIDADE: PATH TRAVERSAL ---
        // Nenhuma validação de "../"
        echo "<h3>Visualizando Arquivo: " . htmlspecialchars($file) . "</h3>";
        echo "<pre>";
        if(file_exists($log_dir . $file)){
            @readfile($log_dir . $file);
        } else {
            echo "Arquivo não encontrado ou permissão negada.";
        }
        echo "</pre>";

    } else {
        // MODO PAINEL CONSOLIDADO
        echo "<h3>Visão Consolidada de Todos os Logs</h3>";

        $log_files = [
            "Log do Sistema (Simulado)" => "system.log",
            "Log de Comandos" => "comandos.log",
            "Log de Telemetria" => "telemetria.log",
            "Log de Diagnóstico" => "diagnostico.log",
            "Log de Auditoria Interna" => "access_logs.log"
        ];

        foreach ($log_files as $title => $filename) {
            echo "<h4>" . htmlspecialchars($title) . "</h4>";
            echo "<pre>";
            if (file_exists($log_dir . $filename)) {
                $lines = file($log_dir . $filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $last_lines = array_slice($lines, -10); // Mostra apenas as últimas 10
                echo htmlspecialchars(implode("\n", $last_lines));
            } else {
                echo "[Arquivo de log vazio ou inexistente]";
            }
            echo "</pre>";
        }
    }
?>
    </div>
</body>
</html>
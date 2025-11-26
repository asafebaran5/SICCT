<?php
// --- BLOCO DE SEGURANÇA ---
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
// --- FIM DO BLOCO DE SEGURANÇA ---
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SICCT - Controle de Satélites</title>
    <style>
        body { font-family: monospace; background-color: #000; color: #0f0; margin: 0; padding: 20px; }
        .container { width: 80%; margin: auto; border: 1px solid #0f0; padding: 20px; background-color: #050505; }
        h1, h2 { color: #0f0; border-bottom: 1px solid #0f0; }
        a { color: #0ff; text-decoration: none; }
        a:hover { text-decoration: underline; background-color: #003300; }
        ul { list-style-type: square; }
        li { margin-bottom: 10px; }
        hr { border: 1px solid #003300; }
    </style>
</head>
<body>
    <div class="container">
        <h1>[ SICCT - Sistema de Controle de Constelação ]</h1>
        <div style="float: right;">
            Usuário: <strong><?php echo htmlspecialchars($_SESSION["username"] ?? 'Unknown'); ?></strong> | 
            <a href="logout.php">[ Sair ]</a>
        </div>
        <p>STATUS ORBITAL: <span style="color: #00ff00; font-weight: bold; blink;">NOMINAL</span></p>
        <hr>

        <h2>Módulos de Operação:</h2>
        <ul>
            <li><a href="comandos.php">Enviar Comandos de Manobra / Carga Útil</a> <span style="color:#555;">(SQL Injection / Code Tampering Target)</span></li>
            <li><a href="telemetria.php">Visualizador de Telemetria Orbital</a> <span style="color:#555;">(Data Exposure)</span></li>
            <li><a href="diagnostico.php">Diagnóstico de Link Downlink</a> <span style="color:#555;">(Command Injection)</span></li>
        </ul>

        <hr>

        <h2>Auditoria e Logs:</h2>
        <ul>
            <li><strong><a href="logs.php">PAINEL DE LOGS CONSOLIDADOS</a></strong></li>
            <hr style="width: 50%; margin-left: 0;">
            <li><a href="logs.php?file=system.log">Ver apenas Log do Sistema</a></li>
            <li><a href="logs.php?file=comandos.log">Ver apenas Log de Comandos</a></li>
            <li><a href="logs.php?file=telemetria.log">Ver apenas Log de Telemetria</a></li>
            <li><a href="logs.php?file=diagnostico.log">Ver apenas Log de Diagnóstico</a></li>
            <li><a href="logs.php?file=access_logs.log">Ver apenas Log de Acesso (Meta-Log)</a></li>
        </ul>

        <hr>
        <p style="font-size: 0.8em; text-align: center;">Acesso restrito. Uso não autorizado constitui crime federal conforme Lei de Segurança Espacial.</p>
    </div>
</body>
</html>
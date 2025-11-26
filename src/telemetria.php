<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Telemetria Orbital</title>
    <style>
        body { font-family: monospace; background-color: #000; color: #0f0; padding: 20px; }
        .container { width: 90%; margin: auto; border: 1px solid #0f0; padding: 20px; }
        h2 { color: #0f0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #0f0; padding: 8px; text-align: left; }
        th { background-color: #003300; }
        a { color: #0ff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>[ Telemetria - Histórico de Comandos ]</h2>
        <?php
            // LOGGING
            $log_file = '/var/log/sicct/telemetria.log';
            $visitor_ip = $_SERVER['REMOTE_ADDR']; 
            $user = $_SESSION['username'];
            $log_message = date('Y-m-d H:i:s') . " - ACESSO: Telemetria visualizada por usuário '$user' ($visitor_ip)\n";
            file_put_contents($log_file, $log_message, FILE_APPEND);
        ?>
        <table>
            <thead>
                <tr>
                    <th>ID Evento</th>
                    <th>Satélite Destino</th>
                    <th>Payload de Comando</th>
                    <th>Timestamp (UTC)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $conn = new mysqli('localhost', 'www-data', '', 'sicct_db');
                    if ($conn->connect_error) { die("<tr><td colspan='4'>Erro DB: " . $conn->connect_error . "</td></tr>"); }

                    $sql = "SELECT id, destino, comando, data_envio FROM comandos_voo ORDER BY data_envio DESC LIMIT 50";
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["destino"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["comando"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["data_envio"]) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Sem dados de telemetria.</td></tr>";
                    }
                    $conn->close();
                ?>
            </tbody>
        </table>
        <br><a href="index.php"><< Voltar</a>
    </div>
</body>
</html>
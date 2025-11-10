<?php
if (!empty($_POST['pais'])) {

    $pais = $_POST['pais'];
    $url = "https://restcountries.com/v3.1/name/" . urlencode($pais);

    $json = @file_get_contents($url);

    if ($json) {
        $info = json_decode($json, true);

        if (!empty($info[0])) {
            $capital   = $info[0]['capital'][0] ?? 'Desconhecida';
            $regiao    = $info[0]['region'] ?? 'Desconhecida';
            $populacao = $info[0]['population'] ?? 0;
            $bandeira  = $info[0]['flags']['png'] ?? '';

            echo "<h2>País: " . htmlspecialchars($pais) . "</h2>";
            echo "Capital: $capital <br>";
            echo "Região: $regiao <br>";
            echo "População: " . number_format($populacao, 0, ',', '.') . "<br><br>";

            if ($bandeira) {
                echo "<img src='$bandeira' width='160'>";
            }
        } else {
            echo "Não achei esse país...";
        }
    } else {
        echo "Erro ao acessar a API.";
    }
}
?>

<form method="post">
    <label>Digite o país:</label><br>
    <input type="text" name="pais" required>
    <button type="submit">Buscar</button>
</form>

<?php
$devises = ["EUR" => 0.30, "USD" => 0.32, "GBP" => 0.25, "JPY" => 48];
$resultat = "";
$erreur   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $montant = $_POST["montant"];
    $code    = $_POST["devise"];

    if ($montant <= 0) {
        $erreur = "Montant invalide";
    } else {
        $resultat = "$montant TND = " . ($montant * $devises[$code]) . " $code";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Convertisseur TND</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            max-width: 540px;
            margin: 50px auto;
            padding: 28px;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        input, select {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        button {
            padding: 10px 18px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        button:active {
            transform: scale(0.98);
        }
        .ok, .erreur {
            padding: 12px 14px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 10px;
        }
        .ok {
            color: #166534;
            background-color: #dcfce7;
            border: 1px solid #86efac;
        }
        .erreur {
            color: #991b1b;
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 11px 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        tr:hover td {
            background-color: #eff6ff;
        }
    </style>
</head>
<body>
    <form method="POST">
        <input type="number" name="montant" step="any" required value="<?= $montant ?? "" ?>">
        <select name="devise">
            <?php foreach ($devises as $d => $t): ?>
                <option value="<?= $d ?>"><?= $d ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Convertir</button>
    </form>

    <?php if ($erreur !== ""): ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php elseif ($resultat !== ""): ?>
        <p class="ok"><?= $resultat ?></p>
    <?php endif; ?>

    <?php if ($resultat !== ""): ?>
        <table>
            <tr>
                <th>Devise</th>
                <th>Valeur</th>
            </tr>
            <?php foreach ($devises as $d => $t): ?>
                <tr>
                    <td><?= $d ?></td>
                    <td><?= $montant * $t ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>



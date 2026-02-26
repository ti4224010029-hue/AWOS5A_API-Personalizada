<?php
$url="https://api.api-onepiece.com/v2/characters/fr";
$ch=curl_init($url);
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>0]);
$data=json_decode(curl_exec($ch),true); curl_close($ch);

function v($val){ return (!empty($val) && $val!==null) ? $val : '???'; }
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><title>One Piece</title>
<style>
body{font-family:Arial;background:#eee;margin:70px 20px}
h1{position:fixed;top:0;left:0;width:100%;background:#000;color:#fff;
   text-align:center;padding:15px;margin:0}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:15px}
.card{background:#fff;border:1px solid #ccc;border-radius:8px;overflow:hidden}
.head{background:#007bff;color:#fff;text-align:center;padding:10px}
.head h3{margin:0;font-size:18px}
.head small{display:block;font-size:13px}
.body{padding:10px}
hr{border:0;border-top:1px solid #ddd;margin:0}
li{list-style:none;font-size:14px;padding:3px 0}
</style>
</head>
<body>

<h1>ONE PIECE</h1>

<div class="grid">
<?php foreach($data as $p): ?>
<div class="card">
    <div class="head">
        <h3><?php echo v($p['name'] ?? null); ?></h3>
        <small>ID: <?php echo v($p['id'] ?? null); ?></small>
    </div>
    <hr>
    <div class="body">
        <ul>
            <li><strong>Edad:</strong> <?php echo v($p['age'] ?? null); ?></li>
            <li><strong>Tamaño:</strong> <?php echo v($p['size'] ?? null); ?></li>
            <li><strong>Recompensa:</strong>
                <?php echo !empty($p['bounty']) ? $p['bounty'].' ฿' : '???'; ?>
            </li>
            <li><strong>Tripulación:</strong>
                <?php echo v($p['crew']['roman_name'] ?? null); ?>
            </li>
            <li><strong>Fruta (Diablo):</strong>
                <?php echo v($p['fruit']['name'] ?? null); ?>
            </li>
        </ul>
    </div>
</div>
<?php endforeach; ?>
</div>

</body>
</html>

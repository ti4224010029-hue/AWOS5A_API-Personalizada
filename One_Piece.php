<?php
$url="https://api.api-onepiece.com/v2/characters/fr";
$ch=curl_init($url);
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>0]);
$data=json_decode(curl_exec($ch),true); curl_close($ch);
function v($x){return(!empty($x)&&$x!==null)?htmlspecialchars($x):'???';}
$pers=null;$q='';
if($_SERVER['REQUEST_METHOD']=='POST'){
$q=trim($_POST['buscar']);
foreach($data as $p)
if($p['id']==$q||stripos($p['name'],$q)!==false){$pers=$p;break;}
}
?>


<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><title>One Piece</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Segoe UI;background:#e9ecef;min-height:100vh;
display:flex;justify-content:center;padding:90px 20px}
h1{position:fixed;top:0;left:0;width:100%;margin:0;padding:18px;
background:#1d3557;color:#e63946;text-align:center;z-index:10}
.container{width:100%;max-width:500px}
.card{background:#fff;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.1);overflow:hidden}
.head{background:#1d3557;color:#fff;text-align:center;padding:20px}
.head p{margin:5px 0 0}
.body{padding:20px}
input,button{width:100%;padding:12px;border-radius:6px;margin-bottom:10px}
button{background:#e63946;color:#fff;border:0;font-weight:600}
ul{list-style:none;padding:0;margin:0}
li{border-bottom:1px solid #eee;padding:6px 0;font-size:14px}
a{display:block;margin-top:15px;text-align:center;text-decoration:none;
background:#1d3557;color:#fff;padding:10px;border-radius:6px}
</style></head><body>

<h1>ONE PIECE</h1>

<div class="container">
<div class="card">
<div class="head">
<p>Buscador de Personajes</p>
</div>
<div class="body">
<?php if(!$pers): ?>
<form method="POST">
<input name="buscar" placeholder="ID o nombre" required>
<button>Buscar Personaje</button>
</form>
<?php else: ?>
<ul>
<li><strong>Nombre:</strong> <?=v($pers['name'])?></li>
<li><strong>ID:</strong> <?=v($pers['id'])?></li>
<li><strong>Edad:</strong> <?=v($pers['age']??null)?></li>
<li><strong>Tamaño:</strong> <?=v($pers['size']??null)?></li>
<li><strong>Recompensa:</strong> <?=!empty($pers['bounty'])?$pers['bounty'].' ฿':'???'?></li>
<li><strong>Tripulación:</strong> <?=v($pers['crew']['roman_name']??null)?></li>
<li><strong>Fruta (Diablo):</strong> <?=v($pers['fruit']['name']??null)?></li>
</ul>
<a href="<?= $_SERVER['PHP_SELF'] ?>">← Nueva búsqueda</a>
<?php endif; ?>
</div></div></div>

</body></html>

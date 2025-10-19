<?php
use App\Core\Helpers;

$csrf = Helpers::csrfToken();
ob_start();
?>
<h1>Gestión de Préstamos</h1>

<form method="get" class="toolbar">
    <input type="hidden" name="c" value="citas">
    <input type="hidden" name="a" value="index">
    
    <input type="search" name="q" placeholder="Buscar por libro o lector" value="<?=htmlspecialchars($q??'')?>" class="p-2 border rounded-l-md focus:ring-blue-500 focus:border-blue-500">

    <select name="estado" class="p-2 border focus:ring-blue-500 focus:border-blue-500">
        <option value="">Estado</option>
        <?php
        $estados = ['prestado', 'devuelto', 'en biblioteca'];
        foreach ($estados as $e):
        ?>
        <option value="<?=$e?>" <?=($estado??'')===$e?'selected':''?>><?=ucfirst($e)?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn btn-primary ml-4">Filtrar</button> 

    <a class="btn" href="?c=citas&a=form">Nuevo Préstamo</a>
</form>



<table class="table">
    <thead>
        <tr>
            <th>Estado</th>
            <th>Fecha Inicio</th>
            <th>Fecha Entrega</th>
            <th>Lector</th>
            <th>Libro</th>
            <th>Imagen</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($prestamos)): ?>
    <?php foreach($prestamos as $p):  ?>
        <tr>
            <td><?=htmlspecialchars(ucfirst($p['estado']))?></td>
            <td><?=$p['fecha_inicio']?></td>
            <td><?=$p['fecha_entrega']?></td>
            <td><?=htmlspecialchars($p['lector_nombre'] ?? 'N/D')?></td>
            <td><?=htmlspecialchars($p['nombre_libro'])?></td>
            <td>
                <?php 
                $imagen_url = trim($p['lector_imagen'] ?? $p['imagen'] ?? ''); 
                if (!empty($imagen_url)): ?>
                    <img src="<?=htmlspecialchars($imagen_url)?>" 
                        alt="Foto del Lector" 
                        style="width:50px; height:60px; object-fit:cover; ; border: 1px solid #ccc;">
                <?php else: ?>
                    N/D
                <?php endif; ?>
            </td>
            <td class="actions">
                <a href="?c=citas&a=form&id=<?=$p['id_prestamo']?>">Editar</a>
                <form method="post" action="?c=citas&a=delete" style="display:inline" onsubmit="return confirm('¿Eliminar préstamo?');">
                    <input type="hidden" name="id_prestamo" value="<?=$p['id_prestamo']?>">
                    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrf)?>">
                    <button class="link danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" style="text-align: center; padding: 20px;">No se encontraron préstamos.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<?php
$pages = $pagination['pages'];
$page = $pagination['page'];
$query = http_build_query([
    'c'=>'citas',
    'a'=>'index',
    'q'=>$q??'',
    'estado'=>$estado??'',
    'range'=>$range??'',
    'desde'=>$desde??'',
    'hasta'=>$hasta??''
]);
if ($pages > 1): ?>
<nav class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
        <a class="<?=$i==$page?'active':''?>" href="?<?=$query?>&page=<?=$i?>"><?=$i?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>

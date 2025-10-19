<?php
use App\Core\Helpers;
$csrf = Helpers::csrfToken();
ob_start(); $isEdit = !empty($prestamo); ?>
<h1><?=$isEdit?'Editar':'Nuevo'?> Préstamo</h1>
<?php if (!empty($errors['_global'])): ?><div class="flash error"><?=htmlspecialchars($errors['_global'])?></div><?php endif; ?>
<form method="post" action="?c=citas&a=save" class="form" id="prestamo-form">
    <?php if ($isEdit): ?><input type="hidden" name="id_prestamo" value="<?=$prestamo['lector_id']?>"><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrf)?>">

    <label>Lector
    <select name="lector_id" required>
        <option value="">Seleccione un Lector</option>
        <?php foreach($lectores as $lector): ?>
            <?php 
                $id = $lector['id_lector']; 
                $nombre_completo = htmlspecialchars($lector['nombre'] . ' ' . $lector['apellido']);
                $selected = ($id == ($prestamo['lector_id']??'')) ? 'selected' : '';
            ?>
            <option value="<?=$id?>" <?=$selected?>><?=$nombre_completo?></option>
        <?php endforeach; ?>
    </select>
    <?php if(!empty($errors['lector_id'])): ?><small class="error"><?=$errors['lector_id']?></small><?php endif; ?>
</label>

    <label>Nombre del Libro
        <input name="nombre_libro" required value="<?=htmlspecialchars($prestamo['nombre_libro']??'')?>">
        <?php if(!empty($errors['nombre_libro'])): ?><small class="error"><?=$errors['nombre_libro']?></small><?php endif; ?>
    </label>

    <div class="row">
        <label>Fecha de Inicio
            <input type="date" name="fecha_inicio" required value="<?=htmlspecialchars($prestamo['fecha_inicio']??'')?>">
            <?php if(!empty($errors['fecha_inicio'])): ?><small class="error"><?=$errors['fecha_inicio']?></small><?php endif; ?>
        </label>
        <label>Fecha de Entrega
            <input type="date" name="fecha_entrega" required value="<?=htmlspecialchars($prestamo['fecha_entrega']??'')?>">
            <?php if(!empty($errors['fecha_entrega'])): ?><small class="error"><?=$errors['fecha_entrega']?></small><?php endif; ?>
        </label>
    </div>

    <label>URL de Imagen
        <input name="imagen" required value="<?=htmlspecialchars($prestamo['imagen']??'')?>" placeholder="URL de imagen del libro">
        <?php if(!empty($errors['imagen'])): ?><small class="error"><?=$errors['imagen']?></small><?php endif; ?>
    </label>

    <label>Estado
        <select name="estado">
            <?php foreach (['prestado','devuelto','en biblioteca'] as $e): ?>
                <option <?=$e==($prestamo['estado']??'prestado')?'selected':''?>><?=$e?></option>
            <?php endforeach; ?>
        </select>
        <?php if(!empty($errors['estado'])): ?><small class="error"><?=$errors['estado']?></small><?php endif; ?>
    </label>

    <button type="submit">Guardar</button>
    <a class="btn" href="?c=citas&a=index">Volver</a>
</form>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/main.php'; ?>

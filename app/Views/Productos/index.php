<h1 class="text-h1">Productos</h1>
<a href="<?= BASE_URL ?>/productos/crear">Agregar nuevo</a>
<ul>
<?php foreach ($productos as$p): ?>
    <li>
        <?=$p->Nombre ?> -
        <?=$p->Precio ?> -
        <?=$p->Stock ?> -
        <?=$p->Categoria ?> -
        <?=$p->CodigoBarra ?> - 

        <a href="<?= BASE_URL ?>/productos/editar/<?=$p->Id ?>">Editar</a> | 
        <a href="<?= BASE_URL ?>/productos/eliminar/<?=$p->Id ?>">Eliminar</a>
    </li>
<?php endforeach; ?>
</ul>

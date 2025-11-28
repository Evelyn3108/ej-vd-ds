<h1>Editar Producto</h1>
<form action="<?= BASE_URL ?>/productos/actualizar/<?=$producto->Id; ?>" method="POST">
    Nombre: <input name="nombre" value="<?=$producto->Nombre; ?>"><br>
    Precio: <input name="precio" value="<?=$producto->Precio; ?>"><br>
    Stock: <input name="stock" value="<?=$producto->Stock; ?>"><br>
    Categoria: <input name="categoria" value="<?=$producto->Categoria; ?>"><br>
    Codigo de Barras: <input name="codigobarra" value="<?=$producto->CodigoBarra; ?>"><br>
    <button type="submit">Actualizar</button>
</form>

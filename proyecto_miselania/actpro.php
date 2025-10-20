<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos_index.css">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php include 'menu.php'; ?>
    <?php
        require_once 'proDAO.php';
        $productosDAO = new ProductosDAO();
        $producto = $productosDAO->obtener_producto($_GET['id']);
    ?>
    <div class="container contenido">
        <div style="margin: 20px;">
            <h2>Editar Producto</h2>
            <form action="actproc.php" method="POST">
                <div>
                    <input type="hidden" name="id" value="<?php echo $producto['ID']; ?>">
                </div>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $producto['NOMBRE']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?php echo $producto['DESCRIPCION']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio:</label>
                    <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo $producto['PRECIO']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="tipo_producto" class="form-label">Tipo de Producto:</label>
                    <select name="tipo_producto" id="tipo_producto" class="form-select" required>
                        <option value="">Seleccione un tipo de producto</option>
                        <?php
                        require_once 'tipodao.php';
                        $tiposDAO = new TiposDAO();
                        $tipos = $tiposDAO->listar();
                        foreach ($tipos as $tipo) {
                            $selected = ($tipo['ID'] == $producto['TIPO_PRODUCTO']) ? 'selected' : '';
                            echo "<option value='" . $tipo['ID'] . "' $selected>" . $tipo['NOMBRE'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                    <input type="hidden" name="accion" value="editar">
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</body>
</html>
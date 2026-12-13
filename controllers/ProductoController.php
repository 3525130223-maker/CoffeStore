
<?php
require_once __DIR__ .'/../models/Producto.php';

class ProductoController {

    public static function listar(){

        $modelos = Producto::buscarTodos();

        include __DIR__ .'/../views/producto/listar.php';
    }

    public static function listarWhere(){

        if(isset($_REQUEST['nombre'])){

            $modelos = Producto::buscarWhere([
                'nombre' => $_REQUEST['nombre']
            ]);

            if(empty($modelos)){

                $mensajeError = "No se encontró un producto con ese nombre";

                include __DIR__ .'/../views/web/error.php';

            }else{

                include __DIR__ .'/../views/producto/listar.php';

            }

        }else{

            include __DIR__ .'/../views/producto/buscarProducto.php';

        }

    }

    public static function listarLike(){

        if(isset($_REQUEST['nombre'])){

            $modelos = Producto::buscarLike($_REQUEST['nombre']);

            if(empty($modelos)){

                $mensajeError = "No se encontraron productos con ese nombre";

                include __DIR__ .'/../views/web/error.php';

            }else{

                include __DIR__ .'/../views/producto/listar.php';

            }

        }else{

            include __DIR__ .'/../views/producto/buscarProducto.php';

        }

    }

    public static function guardar(){

        if(isset($_REQUEST['producto'])){

            $modelo = new Producto();

            $idInsertado = $modelo->guardar();

            if($idInsertado > 0){

                header('location:index.php?opc=producto');

            }else{

                $mensajeError = 'No se guardó el registro';

                include __DIR__ .'/../views/web/error.php';

            }

        }else{

            include __DIR__ .'/../views/producto/guardar.php';

        }

    }

    public static function actualizar($id){

        $modelo = Producto::buscarId($id);

        if($modelo === null){

            $mensajeError = 'No se encontró el registro';

            include __DIR__ .'/../views/web/error.php';

            return null;
        }

        if(isset($_REQUEST['producto'])){

            try{

                if($modelo->actualizar() > 0){

                    header('location:index.php?opc=producto');

                }

            }catch(Exception $e){

                $mensajeError = 'No se actualizó el registro: '.$e->getMessage();

                include __DIR__ .'/../views/web/error.php';

            }

        }else{

            include __DIR__ .'/../views/producto/actualizar.php';

        }

    }

    public static function eliminar($id){

        $modelo = Producto::buscarId($id);

        if($modelo === null){

            $mensajeError = 'No se encontró el registro';

            include __DIR__ .'/../views/web/error.php';

            return null;
        }

        try{

            $modelo->eliminar();

            header('location:index.php?opc=producto');

        }catch(Exception $e){

            $mensajeError = 'No se eliminó el registro';

            include __DIR__ .'/../views/web/error.php';

        }

    }

}
?>

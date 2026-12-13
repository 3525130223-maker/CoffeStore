<?php
require_once __DIR__ .'/../models/Pedido.php';

class PedidoController {

    public static function listar(){

        $modelos = Pedido::buscarTodos();
        include __DIR__ .'/../views/pedido/listar.php';
    }

    public static function listarWhere(){

        if(isset($_REQUEST['estado'])){

            $modelos = Pedido::buscarWhere([
                'estado' => $_REQUEST['estado']
            ]);

            if(empty($modelos)){

                $mensajeError = "No se encontró un pedido con ese estado";

                include __DIR__ .'/../views/web/error.php';

            }else{

                include __DIR__ .'/../views/pedido/listar.php';

            }

        }else{

            include __DIR__ .'/../views/pedido/buscarPedido.php';

        }

    }

    public static function guardar(){

        if(isset($_REQUEST['pedido'])){

            $modelo = new Pedido();

            $idInsertado = $modelo->guardar();

            if($idInsertado > 0){

                header('location:index.php?opc=pedido');

            }else{

                $mensajeError = 'No se guardó el registro';

                include __DIR__ .'/../views/web/error.php';

            }

        }else{

            include __DIR__ .'/../views/pedido/guardar.php';

        }

    }

    public static function actualizar($id){

        $modelo = Pedido::buscarId($id);

        if($modelo === null){

            $mensajeError = 'No se encontró el registro';

            include __DIR__ .'/../views/web/error.php';

            return null;
        }

        if(isset($_REQUEST['pedido'])){

            try{

                if($modelo->actualizar() > 0){

                    header('location:index.php?opc=pedido');

                }

            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro: '.$e->getMessage();
                include __DIR__ .'/../views/web/error.php';

            }

        }else{

            include __DIR__ .'/../views/pedido/actualizar.php';

        }

    }

    public static function eliminar($id){

        $modelo = Pedido::buscarId($id);

        if($modelo === null){

            $mensajeError = 'No se encontró el registro';

            include __DIR__ .'/../views/web/error.php';

            return null;
        }

        try{

            $modelo->eliminar();

            header('location:index.php?opc=pedido');

        }catch(Exception $e){

            $mensajeError = 'No se eliminó el registro';

            include __DIR__ .'/../views/web/error.php';

        }

    }

}
?>
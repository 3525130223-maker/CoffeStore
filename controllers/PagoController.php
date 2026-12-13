<?php
require_once __DIR__ . '/../models/Pago.php';

class PagoController {

    public static function listar(){
        $modelos = Pago::buscarTodos();
        include __DIR__ . '/../views/pagos/listar.php';
    }

    public static function listarWhere(){
        if(isset($_REQUEST['id_pedido'])){

            $modelos = Pago::buscarWhere([
                'id_pedido' => $_REQUEST['id_pedido']
            ]);

            if(empty($modelos)){

                $mensajeError = 'No se encontraron pagos para ese pedido';

                include __DIR__ . '/../views/web/error.php';

            }else{
                include __DIR__ . '/../views/pagos/listar.php';
                
            }

        }else{

            self::listar();

        }

    }

    public static function guardar(){
        
        if(isset($_REQUEST['pagos'])){
            $modelo = new Pago();
            $idInsertado = $modelo->guardar();

            if($idInsertado > 0){
                header('location:index.php?opc=pago');
            }else{
                $mensajeError = 'No se guardó el registro';
                include __DIR__ . '/../views/web/error.php';
            }
        }else{
            include __DIR__ . '/../views/pagos/guardar.php';
        }
    }

    public static function actualizar($id){
        $modelo = Pago::buscarId($id);

        if($modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ . '/../views/web/error.php';
            return null;
        }

        if(isset($_REQUEST['pagos'])){
            try{
                if($modelo->actualizar() > 0){
                    header('location:index.php?opc=pago');
                }
            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro: ' . $e->getMessage();
                include __DIR__ . '/../views/web/error.php';
            }
        }else{
            include __DIR__ . '/../views/pagos/actualizar.php';
        }
    }

    public static function eliminar($id){
        $modelo = Pago::buscarId($id);

        if($modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ . '/../views/web/error.php';
            return null;
        }

        try{
            $modelo->eliminar();
            header('location:index.php?opc=pago');
        }catch(Exception $e){
            $mensajeError = 'No se eliminó el registro';
            include __DIR__ . '/../views/web/error.php';
        }
    }
}
?>

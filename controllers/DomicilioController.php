<?php
require_once __DIR__ .'/../models/Domicilio.php';

class DomicilioController {

    public static function listar(){
        $modelos = Domicilio::buscarTodos();
        include __DIR__ .'/../views/domicilio/listar.php';
       
    }
public static function listarWhere(){
       if( isset($_REQUEST['id_cliente']) ){
        $modelos  =  Domicilio::buscarWhere(['id_cliente' => $_REQUEST['id_cliente']]);
       if (empty($modelos)) {
   $mensajeError = "No se encontro un domicilio con ese ID de cliente";
    include __DIR__ .'/../views/web/error.php'; 
}else {
    include __DIR__ .'/../views/domicilio/listar.php';
}

        }else{
            
            include __DIR__ .'/../views/domicilio/buscarDomicilio.php';
        }
     
    }


    public static function guardar(){
        if( isset($_REQUEST['domicilio']) ){
            $modelo = new Domicilio();
            $idInsertado = $modelo->guardar();
            if( $idInsertado > 0){
                header('location:index.php?opc=domicilio');
            }
            else{
                $mensajeError = 'No se guardó el registro';
                include __DIR__ .'/../views/web/error.php';            }
        }else{
            include __DIR__ .'/../views/domicilio/guardar.php';
        }
    }

    public static function actualizar($id){
       $modelo = Domicilio::buscarId($id); 
       
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }

        if( isset($_REQUEST['domicilio']) ){
           
            try{                
                if( $modelo->actualizar() > 0){
                    
                    header('location:index.php?opc=domicilio');
                }
            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ .'/../views/web/error.php'; 
            }
        }else{
            include __DIR__ .'/../views/domicilio/actualizar.php';
        
        }
        
    }

    public static function eliminar($id){
        $modelo = Domicilio::buscarId($id); 
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }
        try{                
            $modelo->eliminar();
            header('location:index.php?opc=domicilio');
        }catch(Exception $e){
            $mensajeError = 'No se eliminó el registro, posiblemente está relacionado con una reserva';
            include __DIR__ .'/../views/web/error.php'; 
        }
    }
}

?>
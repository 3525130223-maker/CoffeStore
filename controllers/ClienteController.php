<?php
require_once __DIR__ .'/../models/Cliente.php';

class ClienteController {

    public static function listar(){
        $modelos = Cliente::buscarTodos();
        include __DIR__ .'/../views/cliente/listar.php';
       
    }
public static function listarWhere(){
       if( isset($_REQUEST['correo']) ){
        $modelos  =  Cliente::buscarWhere(['correo' => $_REQUEST['correo']]);
       if (empty($modelos)) {
   $mensajeError = "No se encontro un cliente con ese correo";
    include __DIR__ .'/../views/web/error.php'; 
}else {
    include __DIR__ .'/../views/cliente/listar.php';
}

        }else{
            
            include __DIR__ .'/../views/cliente/buscarCliente.php';
        }
     
    }


    public static function guardar(){
        if( isset($_REQUEST['cliente']) ){
            $modelo = new Cliente();
            $idInsertado = $modelo->guardar();
            if( $idInsertado > 0){
                header('location:index.php?opc=cliente');
            }
            else{
                $mensajeError = 'No se guardó el registro';
                include __DIR__ .'/../views/web/error.php';            }
        }else{
            include __DIR__ .'/../views/cliente/guardar.php';
        }
    }

    public static function actualizar($id){
       $modelo = Cliente::buscarId($id); 
       
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }

        if( isset($_REQUEST['cliente']) ){
           
            try{                
                if( $modelo->actualizar() > 0){
                    
                    header('location:index.php?opc=cliente');
                }
            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ .'/../views/web/error.php'; 
            }
        }else{
            include __DIR__ .'/../views/cliente/actualizar.php';
        
        }
        
    }

    public static function eliminar($id){
        $modelo = Cliente::buscarId($id); 
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }
        try{                
            $modelo->eliminar();
            header('location:index.php?opc=cliente');
        }catch(Exception $e){
            $mensajeError = 'No se eliminó el registro, posiblemente está relacionado con una reserva';
            include __DIR__ .'/../views/web/error.php'; 
        }
    }
}

?>
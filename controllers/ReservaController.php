<?php
require_once __DIR__ .'/../models/Reserva.php';
date_default_timezone_set('America/Mexico_City');

class ReservaController {

    public static function listar(){
        $modelos = Reserva::buscarTodos();
        include __DIR__ .'/../views/reserva/listar.php';
    }

      public static function listarHoy(){
        echo date('Y-m-d');
         $modelos  =  Reserva::buscarWhere(['fecha_reserva' => date('Y-m-d')]);
        include __DIR__ .'/../views/reserva/listar.php';
    }
public static function asignarReserva(){
    if(isset($_REQUEST['reserva'])){

       $_REQUEST['reserva']['hora_reserva'] = $_REQUEST['reserva']['hora_reserva'];
        $modelo = new Reserva();
        $idInsertado = $modelo->guardar();

        if($idInsertado > 0){
            header('location:index.php?opc=reserva');
        }else{
            $mensajeError = 'No se guardó el registro quizas no exista el id del cliente';
            include __DIR__ . '/../views/web/error.php';
        }

    }else{
        include __DIR__ . '/../views/reserva/guardar.php';
    }
}
 
    public static function actualizar($id){
        $modelo = Reserva::buscarId($id); 
       
        if( $modelo === null){
            $mensajeError = 'No se encontró el registro';
            include __DIR__ .'/../views/web/error.php'; 
            return null;
        }

        if( isset($_REQUEST['reserva']) ){
           
            try{                
                if( $modelo->actualizar() > 0){
                    
                    header('location:index.php?opc=reserva');
                }
            }catch(Exception $e){
                $mensajeError = 'No se actualizó el registro';
                include __DIR__ .'/../views/web/error.php'; 
            }
        }else{
            include __DIR__ .'/../views/reserva/actualizar.php';
        
        }
        
    }

    public static function eliminar($id){
        $modelo = Reserva::buscarId($id); 
        $modelo->eliminar();
        header('location:index.php?opc=reserva');
    }
}

?>
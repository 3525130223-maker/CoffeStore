<?php
// variable 'opc' solicitud del usuario: rol/listar (controlador/accion)
$opc = $_REQUEST['opc'] ?? null;
if( $opc === null){
    
    return null;
} 

$accion = explode("/",$opc)[1] ?? 'listar';
//
//Se selecciona el controlador: explode("/",$opc)[0] Primera parte de la solicitud (rol) 
$res = match ( explode("/",$opc)[0] ) {
    'rol' =>  rol($accion),
    'usuario' => usuario($accion),
    'usuarioRol' => usuarioRol($accion),
    'auth' => auth($accion),
    'web' => web($accion),
    'cliente' => cliente($accion),
    'reserva' => reserva($accion),
    'pedido' => pedido($accion),
    'pago' => pago($accion),
    '´producto' => producto($accion),
    'domicilio' => domicilio($accion)
};

function rol($accion){
    require_once __DIR__ . '/../../controllers/RolController.php';
    switch ($accion) {
        case 'listar': 
            Auth::verificarRol(['admin']) ? RolController::listar() : null;
            break;
        case 'guardar': 
            Auth::verificarRol(['admin']) ? RolController::guardar() : null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['admin']) ? RolController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['admin']) ? RolController::eliminar($_REQUEST['id']) : null;
            break;
    }
}
function reserva($accion){
    require_once __DIR__ . '/../../controllers/ReservaController.php';
    switch ($accion) {
        case 'listar': 
           Auth::verificarRol(['operador']) ?    ReservaController::listar() : null ;
            break;
            case 'filtrarHoy': 
           Auth::verificarRol(['operador']) ?    ReservaController::listarHoy() : null ;
            break;
        case 'guardar': 
          Auth::verificarRol(['operador']) ?  ReservaController::asignarReserva() :null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['operador']) ? ReservaController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['operador']) ? ReservaController::eliminar($_REQUEST['id']) : null;
            break;
    }    
}

function cliente($accion){
    require_once __DIR__ . '/../../controllers/ClienteController.php';
    switch ($accion) {
         case 'buscarCliente': 
           Auth::verificarRol(['operador']) ?    ClienteController::listarWhere() : null ;
            break;
        case 'listar': 
           Auth::verificarRol(['operador']) ?    ClienteController::listar() : null ;
            break;
        case 'guardar': 
          Auth::verificarRol(['operador']) ?  ClienteController::guardar() :null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['operador']) ? ClienteController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['operador']) ? ClienteController::eliminar($_REQUEST['id']) : null;
            break;
    }    
}
function pedido($accion){
    require_once __DIR__ . '/../../controllers/PedidoController.php';
    switch ($accion) {
        case 'buscarPedido':
            Auth::verificarRol(['operador'])? PedidoController::listarWhere(): null;
            break;
        case 'listar':
            Auth::verificarRol(['operador'])? PedidoController::listar(): null;
            break;
        case 'guardar':Auth::verificarRol(['operador'])? PedidoController::guardar(): null;
            break;
        case 'actualizar':
            Auth::verificarRol(['operador'])? PedidoController::actualizar($_REQUEST['id']): null;
            break;
        case 'eliminar':
            Auth::verificarRol(['operador'])? PedidoController::eliminar($_REQUEST['id']): null;
            break;
    }
}

function producto($accion){

    require_once __DIR__ . '/../../controllers/ProductoController.php';

    switch ($accion) {

        case 'listar':
            Auth::verificarRol(['admin','operador']) ? ProductoController::listar() : null;
            break;

        case 'guardar':
            Auth::verificarRol(['admin','operador']) ? ProductoController::guardar() : null;
            break;

        case 'actualizar':
            Auth::verificarRol(['admin','operador']) ? ProductoController::actualizar($_REQUEST['id']) : null;
            break;

        case 'eliminar':
            Auth::verificarRol(['admin','operador']) ? ProductoController::eliminar($_REQUEST['id']) : null;
            break;
    }
}

function pago($accion){
    require_once __DIR__ . '/../../controllers/PagoController.php';
    switch ($accion) {
        case 'listar':
            Auth::verificarRol(['operador']) ? PagoController::listar() : null;
            break;
        case 'guardar':
            Auth::verificarRol(['operador']) ? PagoController::guardar() : null;
            break;
        case 'actualizar':
            Auth::verificarRol(['operador']) ? PagoController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar':
            Auth::verificarRol(['operador']) ? PagoController::eliminar($_REQUEST['id']) : null;
            break;
        default:
            Auth::verificarRol(['operador']) ? PagoController::listar() : null;
            break;
    }
}

function domicilio($accion){
    require_once __DIR__ . '/../../controllers/DomicilioController.php';
    switch ($accion) {
        case 'buscarDomicilio':
            Auth::verificarRol(['operador'])? DomicilioController::listarWhere(): null;
            break;
        case 'listar':
            Auth::verificarRol(['operador'])? DomicilioController::listar(): null;
            break;
        case 'guardar':Auth::verificarRol(['operador'])? DomicilioController::guardar(): null;
            break;
        case 'actualizar':
            Auth::verificarRol(['operador'])? DomicilioController::actualizar($_REQUEST['id']): null;
            break;
        case 'eliminar':
            Auth::verificarRol(['operador'])? DomicilioController::eliminar($_REQUEST['id']): null;
            break;
    }
}

function usuario($accion){
    require_once __DIR__ . '/../../controllers/UsuarioController.php';
    switch ($accion) {
        case 'listar': 
           Auth::verificarRol(['admin']) ?    UsuarioController::listar() : null ;
            break;
        case 'guardar': 
          Auth::verificarRol(['admin']) ?  UsuarioController::guardar() :null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['admin']) ? UsuarioController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['admin']) ? UsuarioController::eliminar($_REQUEST['id']) : null;
            break;
    }    
}

function usuarioRol($accion){
    require_once __DIR__ . '/../../controllers/UsuarioRolController.php';
    switch ($accion) {
        case 'listar': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::listar() : null;
            break;
        case 'asignarRol': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::asignarRol() : null;
            break;
        case 'actualizar': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::actualizar($_REQUEST['id']) : null;
            break;
        case 'eliminar': 
            Auth::verificarRol(['admin']) ? UsuarioRolController::eliminar($_REQUEST['id']) : null;
            break;
    }
}

function auth($accion){
    require_once __DIR__ . '/../../controllers/AuthController.php';
    $authController = new AuthController();

    switch ($accion) {
        case 'login':
            $authController->login();
            break;
    
        case 'logout':
            $authController->logout();
            break;

        case 'login':
            $authController->login();
            break;
    }
}

function web($accion){
    switch ($accion) {
        case 'error':
            include __DIR__ .'/../web/error.php';
            break;
    }
}
?>


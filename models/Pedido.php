<?php
require_once __DIR__ . '/../config/BD.php';

class Pedido extends BD {

    private static $tabla = 'pedido';

    private $columnas = [
        'id_pedido' => 'pk',
        'id_cliente' => 'not_null',
        'fecha' => 'not_null',
        'total' => 'not_null',
        'estado' => 'null'
    ];

    public $atributo = [];

    public function __construct(){
        parent::__construct();

        $this->atributo = [
            'id_pedido' => 0,
            'id_cliente' => null,
            'fecha' => null,
            'total' => null,
            'estado' => 'Pendiente'
        ];
    }

    public function verificarDatos(null|array $valores = null){

        if(!isset($valores)){
            if(isset($_REQUEST[self::$tabla])){
                $valores = $_REQUEST[self::$tabla];
            }else{
                return null;
            }
        }

        foreach($this->columnas as $key => $value){

            if($value == 'not_null'){

                if(!array_key_exists($key, $valores)){
                    return null;
                }
            }
        }

        return $valores;
    }

    public function actualizarAtributo(array $atributo){

        foreach($atributo as $key => $value){

            if(array_key_exists($key, $this->atributo)){
                $this->atributo[$key] = $value;
            }
        }
    }

    public static function buscarId(int $id){

        $sql = "SELECT * FROM ".self::$tabla." WHERE id_pedido = $id LIMIT 1";

        $modelo = new static();

        $valores = $modelo->select($sql);

        if($modelo->registrosAfectados() > 0){

            $modelo->actualizarAtributo($valores[0]);

            return $modelo;
        }

        return null;
    }

    public static function buscarTodos(){

        $sql = "SELECT * FROM ".self::$tabla;

        $valores = (new static())->select($sql);

        $modelos = [];

        foreach($valores as $value){

            $n = new static();

            $n->actualizarAtributo($value);

            $modelos[] = $n;
        }

        return $modelos;
    }

    public static function buscarWhere(array $condicion){

        $condiciones = [];
        $params = [];

        foreach($condicion as $key => $value){

            $condiciones[] = $key . " = ?";
            $params[] = $value;
        }

        $sql = "SELECT * FROM ".self::$tabla." WHERE ".implode(" AND ", $condiciones);

        $valores = (new static())->select($sql, $params);

        $modelos = [];

        foreach($valores as $value){

            $n = new static();

            $n->actualizarAtributo($value);

            $modelos[] = $n;
        }

        return $modelos;
    }

    public function guardar(null|array $valores = null){

        $valores = $this->verificarDatos($valores);

        if($valores == null){
            return 0;
        }

        if(
            !isset($valores['estado']) ||
            empty($valores['estado'])
        ){
            $valores['estado'] = 'Pendiente';
        }

        $col = '';
        $val = '';
        $params = [];

        foreach($this->columnas as $key => $value){

            if($key == 'id_pedido'){
                continue;
            }

            if(array_key_exists($key, $valores)){

                $col .= $key.',';
                $val .= '?,';
                $params[] = $valores[$key];
            }
        }

        $col = substr($col, 0, -1);
        $val = substr($val, 0, -1);

        $sql = "INSERT INTO ".self::$tabla." ($col) VALUES ($val)";

        $idInsertado = $this->insert($sql, $params);

        if($idInsertado > 0){

            $this->atributo['id_pedido'] = $idInsertado;

            $this->actualizarAtributo($valores);
        }

        return $idInsertado;
    }

    public function actualizar(null|array $valores = null){

        $valores = $this->verificarDatos($valores);

        if($valores == null){
            return 0;
        }

        $val = '';
        $params = [];

        foreach($this->columnas as $key => $value){

            if($key == 'id_pedido'){
                continue;
            }

            if(array_key_exists($key, $valores)){

                $val .= $key.'=?,';
                $params[] = $valores[$key];
            }
        }

        $val = substr($val, 0, -1);

        $sql = "UPDATE ".self::$tabla." SET $val WHERE id_pedido=".$this->atributo['id_pedido'];

        $this->update($sql, $params);

        if($this->registrosAfectados() > 0){

            $this->actualizarAtributo($valores);
        }

        return $this->registrosAfectados();
    }

    public function eliminar(){

        $sql = "DELETE FROM ".self::$tabla." WHERE id_pedido=".$this->atributo['id_pedido'];

        $this->delete($sql);

        return $this->registrosAfectados();
    }

    public function obtenerEstado(){

        return $this->atributo['estado'];
    }

    public function actualizarEstado($estado){

        $sql = "UPDATE ".self::$tabla." SET estado = ? WHERE id_pedido = ?";

        $this->update(
            $sql,
            [
                $estado,
                $this->atributo['id_pedido']
            ]
        );

        if($this->registrosAfectados() > 0){

            $this->atributo['estado'] = $estado;
        }

        return $this->registrosAfectados();
    }
}
?>
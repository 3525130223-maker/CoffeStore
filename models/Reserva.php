<?php
require_once __DIR__ . '/../config/BD.php';
require_once __DIR__ . '/Cliente.php';
class Reserva extends BD {
    private static $tabla='reserva';
    private $columnas=[
        'id'=>'pk',
        'fecha_reserva'=>'not_null',
        'hora_reserva'=>'not_null',
        'estatus'=>'null',
        'id_cliente'=>'not_null',
         'cliente'=>'null',
    ];

    public $atributo=[];

    public function __construct(){
        parent::__construct();
        $this->atributo=[
        'id'=>0,
         'fecha_reserva'=>null,
        'hora_reserva'=>null,
        'estatus'=>null,
        'id_cliente'=>null,
         'cliente'=>null
        ];
    }

    public function verificarDatos(null|array $valores = null){
        if( !isset($valores) ){
            if( isset($_REQUEST[self::$tabla] ) ){
                $valores= $_REQUEST[self::$tabla];
            }else{
                return null;
            }
        }

        foreach($this->columnas as $key => $value){
            if($value == 'not_null'){
                if( !array_key_exists($key , $valores) ){
                    return null;
                }
            }
        }
        return $valores;
    }

    public function actualizarAtributo(array $atributo){
        foreach($atributo as $key => $value){
            if( array_key_exists($key , $this->atributo) ){
                $this->atributo[$key]=$value;
            }
        }
    }

    public static function buscarId(int $id){
        $sql = "select * from ".self::$tabla." where id=$id limit 1";
        $modelo = new static();
        $valores = $modelo->select($sql);
        if( $modelo->registrosAfectados() > 0 ){
            $modelo->actualizarAtributo($valores[0]);
            return $modelo;
        }
        return null;
    }

    public static function buscarTodos(){
        $sql = "select * from ".self::$tabla;
        $valores = (new static())->select($sql); 
        $modelos = [];
        foreach($valores as $value){
            $n = new static();
            $n->actualizarAtributo($value); 
             $n->atributo['cliente']= Cliente::buscarId($n->atributo['id_cliente']);
            $modelos[] = $n; 
        }
        return $modelos;
    }

    public static function buscarLike(null|array $valores = null){
        if( !isset($valores) ){
            if( isset($_REQUEST[self::$tabla] ) ){
                $valores = $_REQUEST[self::$tabla];
            }else{
                return self::buscarTodos();
            }
        }
        $col='';
        foreach($valores as $key => $value){
            if( array_key_exists($key , $valores) ){
                    $col .= " $key like '%".$valores[$key]."%' AND";
            }
        }

        $col = substr($col, 0, -3);   
        
        $sql = "select * from ".self::$tabla." WHERE ".$col;
        $valores = (new static())->select($sql); 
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
        if( $valores == null)
        {  return 0;  }

        if(isset($valores['password'])){
            $hash = password_hash($valores['password'], PASSWORD_DEFAULT);
            $valores['password'] = $hash;
        }

        $col='';
        $val='';
        $params = []; 
        foreach($this->columnas as $key => $value){
            if( array_key_exists($key , $valores) ){
                    $col .= ' '.$key.',';
                    $val .= "?,";
                    $params[]=$valores[$key];
            }
        }
        $col = substr($col, 0, -1);
        $val = substr($val, 0, -1);
        $sql = "insert into ".self::$tabla." ($col) values ( $val )";
        $idInsertado = $this->insert($sql, $params);
        
        if($idInsertado > 0){
            $this->atributo['id'] = $idInsertado;
            $this->actualizarAtributo($valores);
        }
        return $idInsertado;
    }

    public function actualizar(null|array $valores = null){
        $valores = $this->verificarDatos($valores);
        if( $valores == null)
        {  return 0;  }

        $val='';
        $params = []; 
        foreach($this->columnas as $key => $value){
            if( array_key_exists($key , $valores) ){
                    $val .= ' '.$key.'=?,';
                    $params[]=$valores[$key];
            }
        }
        
        $val = substr($val, 0, -1);
        $sql = "update ".self::$tabla." set $val where id=".$this->atributo['id'];
        $this->update($sql, $params);
        
        if($this->registrosAfectados() > 0){
            $this->actualizarAtributo($valores);
        }
        return $this->registrosAfectados();
    }

    public function eliminar(){
        $sql = "delete from ".self::$tabla." where id=".$this->atributo['id'];
        $this->delete($sql);
        return $this->registrosAfectados();
    }

    public static function buscarWhere(array $condicion){
    $condiciones = [];
    $params = [];

    foreach($condicion as $key => $value){
        $condiciones[] = $key . " = ?";
        $params[] = $value;
    }

    $sql = "select * from " . self::$tabla . " where " . implode(" AND ", $condiciones);

    $valores = (new static())->select($sql, $params);

    $modelos = [];
   
    foreach($valores as $value){
        $n = new static();
        $n->actualizarAtributo($value);
           $n->atributo['cliente']= Cliente::buscarId($n->atributo['id_cliente']);
        $modelos[] = $n;

    }

    return $modelos;
}
}

?>
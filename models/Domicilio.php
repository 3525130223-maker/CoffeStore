<?php
require_once __DIR__ . '/../config/BD.php';

class Domicilio extends BD {
    private static $tabla='domicilio';
    private $columnas=[
        'id'=>'pk',
        'alias'=>'not_null',
        'calle_numero'=>'not_null',
        'colonia'=>'not_null',
        'referencias'=>'null',
        'id_cliente'=>'not_null'
    ];

    public $atributo=[];

    public function __construct(){
        parent::__construct();
        $this->atributo=[
            'id'=>0,
            'alias'=>null,
            'calle_numero'=>null,
            'colonia'=>null,
            'referencias'=>null,
            'id_cliente'=>null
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

    $sql = "select * from " . self::$tabla . " where " . implode(" AND ", $condiciones);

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
        if( $valores == null)
        {  return 0;  }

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
         echo "<script>alert('" . $sql . "');</script>";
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
}

/** Test  */

// Guardar a través de POST y GET 
// http://localhost/mvc/models/Domicilio.php?opc=domicilio/guardar&domicilio[alias]=Casa
//$domicilio->guardar();

// Directo
//$domicilio->guardar(['alias'=> 'Trabajo']);

// Actualizar a través de POST y GET  
// http://localhost/mvc/models/Domicilio.php?opc=domicilio/actualizar&domicilio[alias]=Casa
// $domicilio = Domicilio::buscarId(1); //Retorna un objeto domicilio que representa el registro
// $domicilio->actualizar();
// var_dump( $domicilio->atributo );

// Directo
//$domicilio = Domicilio::buscarId(67); 
 //$domicilio->actualizar(['alias'=> 'Chofer']);
// var_dump( $domicilio->atributo );

// Eliminar
//$domicilio = Domicilio::buscarId(66); //Retorna un objeto domicilio que representa el registro
//$domicilio->eliminar();

// Mostrar buscarTodos

?>
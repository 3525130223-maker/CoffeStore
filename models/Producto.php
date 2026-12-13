
<?php
require_once __DIR__ . '/../config/BD.php';

class Producto extends BD {

    private static $tabla = 'producto';

    private $columnas = [
        'id_producto' => 'pk',
        'nombre' => 'not_null',
        'descripcion' => 'null',
        'precio' => 'not_null',
        'stock' => 'not_null'
    ];

    public $atributo = [];

    public function __construct(){
        parent::__construct();

        $this->atributo = [
            'id_producto' => 0,
            'nombre' => null,
            'descripcion' => null,
            'precio' => null,
            'stock' => 0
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

        $sql = "SELECT * FROM ".self::$tabla.
               " WHERE id_producto = $id LIMIT 1";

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

        $sql = "SELECT * FROM ".self::$tabla.
               " WHERE ".implode(" AND ", $condiciones);

        $valores = (new static())->select($sql, $params);

        $modelos = [];

        foreach($valores as $value){

            $n = new static();

            $n->actualizarAtributo($value);

            $modelos[] = $n;
        }

        return $modelos;
    }


    public static function buscarLike(string $nombre){

        $sql = "SELECT * FROM ".self::$tabla.
            " WHERE nombre LIKE ?";

        $valores = (new static())->select(
            $sql,
            ['%'.$nombre.'%']
        );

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

        $col = '';
        $val = '';
        $params = [];

        foreach($this->columnas as $key => $value){

            if($key == 'id_producto'){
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

        $sql = "INSERT INTO ".self::$tabla.
               " ($col) VALUES ($val)";

        $idInsertado = $this->insert($sql, $params);

        if($idInsertado > 0){

            $this->atributo['id_producto'] = $idInsertado;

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

            if($key == 'id_producto'){
                continue;
            }

            if(array_key_exists($key, $valores)){

                $val .= $key.'=?,';
                $params[] = $valores[$key];
            }
        }

        $val = substr($val, 0, -1);

        $sql = "UPDATE ".self::$tabla.
               " SET $val WHERE id_producto=".$this->atributo['id_producto'];

        $this->update($sql, $params);

        if($this->registrosAfectados() > 0){

            $this->actualizarAtributo($valores);
        }

        return $this->registrosAfectados();
    }

    public function eliminar(){

        $sql = "DELETE FROM ".self::$tabla.
               " WHERE id_producto=".$this->atributo['id_producto'];

        $this->delete($sql);

        return $this->registrosAfectados();
    }
}
?>

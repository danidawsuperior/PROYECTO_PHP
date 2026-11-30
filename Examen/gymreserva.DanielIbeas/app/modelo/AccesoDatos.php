<?php
require_once "Clase.php";
require_once "Socio.php";

class AccesoDatos
{

    private static $modelo = null;
    private $dbh = null;
    private $stmt = null;

    public static function initModelo()
    {
        if (self::$modelo == null) {
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }

    // CAMBIAR LA CONTRASEÑA
    private function __construct()
    {

        try {
            $dsn = "mysql:host=localhost;dbname=gestionfitness;charset=utf8";
            $this->dbh = new PDO($dsn, "root", "");
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexión " . $e->getMessage();
            exit();
        }
        // Construyo la consulta
    }

    public function comprobarSocio( $codigo)
    {
        $resu = null;
        $stmt = $this->dbh->prepare("Select * from socio where codigo_socio = :codigo ");
        $stmt->bindValue(":codigo", $codigo);
        $stmt->setFetchMode(PDO::FETCH_CLASS, "Socio");
        if ($stmt->execute()) {
            if ($siSocio = $stmt->fetch()) {
                $resu = $siSocio;
            }
        }
        return $resu;
    }

    public function verClases (string $actividadSeleccionada) {
        $clase = null;
        $stmt = $this->dbh->prepare("Select * from clase where actividad = :actividadSeleccionada ");
        $stmt->bindValue(":actividadSeleccionada", $actividadSeleccionada);
        $stmt->setFetchMode(PDO::FETCH_CLASS,"Clase");
        if($stmt->execute()){
            if($siClase = $stmt->fetch()) {
                $clase = $siClase;
            }
        }
        return $clase;
    }

    public function aumentarAsistencia (int $codigoSocio){
        $stmt = $this -> dbh -> prepare("update socio set contador_asistencias = contador_asistencias + 1 where codigo_socio = :codigoSocio");
        $stmt -> bindValue(":codigoSocio",$codigoSocio);
        $stmt -> execute();
    }

    public function decrementarPlazasDisponibles (string $actividadSeleccionada){
        $stmt = $this -> dbh -> prepare("update clase set plazas_libres = plazas_libres - 1 where actividad = :actividadSeleccionada");
        $stmt -> bindValue(":actividadSeleccionada",$actividadSeleccionada);
        $stmt -> execute();
    }

       
    

   
}

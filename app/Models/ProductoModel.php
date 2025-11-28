<?php
namespace App\Models;

use App\Database\Database;

class ProductoModel {
    private const NOMBRE_CLASE = ProductoModel::class;
    
    public $Id;
    public $Nombre;
    public $Precio;
    public $Stock;
    public $Categoria;
    public $CodigoBarra;
    
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function obtenerTodos() {
        $stmt = $this->db->prepare("SELECT * FROM productos");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::NOMBRE_CLASE);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE Id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchObject(self::NOMBRE_CLASE);
    }

    public function agregar($data) {
        $stmt = $this->db->prepare("INSERT INTO productos (Nombre, Precio, Stock, Categoria, CodigoBarra)
         VALUES (:nombre, :precio, :stock, :categoria, :codigobarra)");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'precio' => $data['precio'],
            'stock' => $data['stock'],
            'categoria' => $data['categoria'],
            'codigobarra' => $data['codigobarra']
        ]);
    }

    public function actualizar($id, $data) {
        $stmt = $this->db->prepare("UPDATE productos SET Nombre = :nombre, Precio = :precio, Stock = :stock,
        Categoria = :categoria, CodigoBarra = :codigobarra WHERE Id = :id");
        return $stmt->execute([
            'id' => $id,
            'nombre' => $data['nombre'],
            'precio' => $data['precio'],
            'stock' => $data['stock'],
            'categoria' => $data['categoria'],
            'codigobarra' => $data['codigobarra']
        ]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE Id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

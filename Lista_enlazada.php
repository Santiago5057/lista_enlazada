<?php
class Nodo {
    public $dato;
    public $siguiente;

    public function __construct($dato){
        $this->dato = $dato;
        $this->siguiente = null;
    }
}

class ListaEnlazada {
    private $cabeza;

    public function _construct() {
        $this->cabeza = null;
    }

    public function insertar($dato) {
        $nuevoNodo = new Nodo($dato);
        if ($this->cabeza === null) {
            $this->cabeza = $nuevoNodo;
        } else {
            $actual = $this->cabeza;
            while ($actual->siguiente !== null) {
                $actual = $actual->siguiente;
            }
            $actual->siguiente = $nuevoNodo;
        }
    }

    public function mostrar() {
        $actual = $this->cabeza;
        echo " lista: ";
        while ($actual !== null) {
            echo $actual->dato . " -> 2 ";
            $actual = $actual->siguiente;
        }
        echo "NULL\n";
    }

    public function eliminar($valor) {
        if ($this->cabeza === null) return;

        if ($this->cabeza->dato == $valor) {
            $this->cabeza = $this->cabeza->siguiente;
            return;
        }

        $actual = $this->cabeza;
        while ($actual->siguiente !== null && $actual->siguiente->dato != $valor) {
            $actual = $actual->siguiente;
        }

        if ($actual->siguiente !== null) {
            $actual->siguiente = $actual->siguiente->siguiente;
        }
    }
}

$lista = new ListaEnlazada();
$lista->insertar(10);
$lista->insertar(20);
$lista->insertar(30);
$lista->insertar(40);

echo "<h3>Lista original:</h3>";
$lista->mostrar();

echo "<h3>Eliminando el valor 20...:</h3>";
$lista->eliminar(20);

echo "<h3>Lista despuees de eliminar:</h3>";
$lista->mostrar();

?>
<?php
//Inicializa el codigo con la etiqueta definiendo asi
//el bloque de codigo como html 
//Hola mundo 
/*
esto es comentario de 
varias lineas
*/
/*echo es el comando de impresion en terminal
mas comun. 

Se usa \n para saltos de lineas
\t es la tabulacion
*/
echo "Hola, PHP\n";

//--------------------Variables-----------------------------//
//Variables se definen siempre con el signo de $ siempre
$my_string = "Esta es mi primera cadena de texto en php";
//Concatena con . no con simbolo +
echo $my_string . "\n";

//se puede imprimir el tipo de dato que es cada variable
echo gettype($my_string) . "\n";

//el tipado es dinamico 
$my_string = 6;
echo $my_string . "\n";
echo gettype($my_string) . "\n";
$my_string = "Esta es mi primera cadena de texto en php";
//Integer
$my_int = 7;
$my_int = $my_int + 4;
echo $my_int . "\n";
echo $my_int - 1 . "\n";
echo $my_int . "\n";
echo gettype($my_int) . "\n";

//floats o decimales
$my_double = 6.5;
echo gettype($my_double) . "\n";
echo $my_int + $my_double . "\n";
echo gettype($my_double) . "\n";

//Booleanos
//Cuando es true nos imprime 1
$my_boolean = true;
echo $my_boolean . "\n";
//Cuando es false es valor 0 y no se imprime 
// $my_boolean = false;
echo $my_boolean . "\n";

//-----Interpolacion------//

echo "El valor de mi integer es $my_int y el de mi boolean es $my_boolean.\n";

//-----------Constantes-----------------//
/* Para buena practica las constantes deben de escribirse en mayusculas
y separada por guion bajo
*/
const MY_CONSTANT = "Valor de la constante";
//Para imprimir constantes no se necesita el simbolo $
echo MY_CONSTANT . "\n";

//------Listas----//
$my_array = [$my_string, $my_double, $my_boolean];
echo gettype( $my_array ) . "\n";
//Para imprimir se debe decir el valor de la posicion que deseamos imprimir
echo $my_array[0] . "\n";
echo $my_array[3] . "\n";

//---Añadir datos al array con una operacion del sistema push---//
/*Primero se declara el array al que añadiremos el nuevo
valor y luego le decimos el valor que se añadira al array
en este caso la variable de tipo int
*/
array_push($my_array, $my_int);
/*Para imprimir todo el array usamos la operacion print_r
que si imprimira toda la estructura del array
*/
print_r($my_array);

//----------Estrutura de Diccionario------------//
/* es una estrutura que sus elementos se estruturan
por elementos clave/valor 
*/


$my_dic = array("string" => $my_string, "int" => $my_int, "boolean" => $my_boolean);
echo gettype($my_dic) . "\n"; 
/*
Vemos que el tipo que imprime es array. La sintaxis termina siendo un array
al que se le asocian claves y valores
*/
print_r( $my_dic );
/*
Podemos ver que deja de ser un array de posiciones numerico
sino con nombre cada posicion, es decir, si intentamos imprimir la posicion 0
no nos mostrara nada porque esa posicion le asiganamos un campo 
que en este caso es string
*/
echo $my_dic['string'] . "\n";

//----------Estrutuctura de tipo set---------//

array_push($my_array, "Brais");
array_push($my_array, "Brais");
print_r($my_array);
 
/*
la caracteristica fundamental de los set es que
no se repiten valores 
*/
/*
php tiene una operacion para array que es array_unique que hacer
que los valores no se repitan 
*/
print_r(array_unique($my_array));

//------Flujos de datos---------//
//Existe for y foreach

for ($index = 0; $index <= 10; $index++) {
    echo $index . "\n";
}
/* 
Al foreach con la instruccion as le asignamos el nombre 
de la variable en la que se guardara cada item de array
*/
foreach ($my_array as $item) {
    echo $item ."\n";
}

/*
con el while definimos la condicion que hara ejecutar el 
bucle
*/
$a = 0;
//Para poder definir la longitud o el valor hasta donde queda el array
//con la operacion sizeof($my_array)

        // while ($a < 10) {
        // echo $my_array[$a] . "\n"; 
        // }
//Le decimos que el indice sea menor o igual que la longitud del array
/* sizeof no dice el tamaño total del array
pero su valor es empieza en 1 mientras que el array empieza en 0
de esta manera añadimos un -1 que le dice que empezara 
en 0 en lugar de 1
*/
while ($a < sizeof($my_array) - 1) {
echo $my_array[$a] . "\n";
//para que cumpla el criterio se incrementa el indice
$a++;
}

//---Control de flujo---/

$my_int = 12;
$my_string = "Hola";
if($my_int == 11 && $my_string == "Hola") {
    echo "El valor es 11\n";
}else if($my_int == 12 || $my_string == "Hola") {
    echo "El valor es 12\n";
}else {
    echo "El valor no es 11\n";
}

//----- Funciones-----//

/*
Tiene una palabra reservada para funciones que es function
*/
//en las funciones le podemos tipar el valor que va recibir
//Para hacer un tipado estatico
function print_number(int $my_number) {
    echo $my_number . "\n";
}

// print_number("Hola");
print_number(11);
print_number(12);

//-----Clases-----//
//estruturar
class MyClass {
public $name;
public $age;

//copnstrutor tiene palabra reservada
//con -> es una manera de acceder y asignar valor

    function __construct($name, $age) {
    $this->name = $name;
    $this->age = $age;
}
}
//declaramos el nuevo objeto
$my_class = new MyClass("Brais", 25);
print_r($my_class);
//accedemos al nombre del parametro
echo $my_class->name;
//sintaxis para renombrar o cambiar el valor de la variable que contiene la clase
$my_class->name = "Anileth";
echo gettype($my_class);
?> 
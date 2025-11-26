<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pedido;
use Exception;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    //Practicando con ELOQUENT
    //Ejercicio 1
    public function ejercicio1()
    {
        try {
            //Insertamos con Eloquent los datos a la tabla USUARIO
            $usuarios = [
                ['name' => 'Evie', 'email' => 'evie@gmail.com', 'phone' => '24517854'],
                ['name' => 'Kaz', 'email' => 'kaz@gmail.com', 'phone' => '15246238'],
                ['name' => 'Trystan', 'email' => 'trystan@gmail.com', 'phone' => '36487512'],
                ['name' => 'Inej', 'email' => 'inej@gmail.com', 'phone' => '24514896'],
                ['name' => 'Mathias', 'email' => 'mathias@gmail.com', 'phone' => '24514562'],
            ];

            $usersCreated = []; //array para los usuarios creados

            foreach ($usuarios as $u) {
                $usersCreated[] = User::create($u);
            }

            //Insertamos con Eloquent los datos a la tabla PEDIDOS
            $pedidos = [
                ['producto' => 'collar', 'cantidad' => 5, 'total' => 75, 'user_id' => $usersCreated[0]->id], //Asociar los usuarios con sus respectivos pedidos
                ['producto' => 'vestido', 'cantidad' => 4, 'total' => 140, 'user_id' => $usersCreated[1]->id],
                ['producto' => 'camisa', 'cantidad' => 9, 'total' => 375, 'user_id' => $usersCreated[2]->id],
                ['producto' => 'pantalon', 'cantidad' => 7, 'total' => 280, 'user_id' => $usersCreated[3]->id],
                ['producto' => 'zapatos', 'cantidad' => 6, 'total' => 425, 'user_id' => $usersCreated[4]->id],
            ];

            $pedidosCreated = []; //array para los pedidos creados

            foreach ($pedidos as $p) {
                $pedidosCreated[] = Pedido::create($p);
            }

            //Mostrar en Postman
            return response()->json([
                'message' => 'Records Created Successfully',
                'user' => $usersCreated,
                'pedido' => $pedidosCreated,
                'status' => 201
            ], 201);
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    //Ejercicio 2
    public function ejercicio2()
    {
        try {
            //Traemos los pedidos del ID 2 usuario con Eloquent
            $pedidos = Pedido::where(['user_id' => 2])->get(); //También se puede poner Pedido::where('user_id', 2)->get();

            //Mostrar en Postman
            return response()->json([
                'data' => $pedidos,
                'status' => 201
            ], 201);
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    //Ejercicio 3
    public function ejercicio3()
    {
        try {

            //Traemos los pedidos más nombre y correo de usuarios con Eloquent
            $pedidos = Pedido::with(['user:id,name,email'])->get();

            //Mostrar en Postman
            return response()->json([
                'data' => $pedidos,
                'status' => 201
            ], 201);
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    //Ejercicio 4
    public function ejercicio4()
    {
        try {

            //Traemos los pedidos cuyo total esté en el rango de $100 a $250 con Eloquent
            $pedidosRango = Pedido::with(['user:id,name,email'])->where('total', '>', 100)->where('total', '<', 250)->get();

            //Mostrar en Postman
            return response()->json([
                'data' => $pedidosRango,
                'status' => 201
            ], 201);
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    //Practicando con QUERY BUILDER
    //Ejercicio 5
    public function ejercicio5()
    {

        try {
            //Con Query Builder y llamando el método desde User.php
            $result = (new User())->getNamesWithInitialRQueryBuilder();

            //Mostrar en Postman
            return response()->json([
                'data' => $result,//No hay nombres con R por lo que muestra un array vacío :)
                'status' => 200
            ], 200);
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    public function ejercicio6()
    {
        try {

            $id = 5; //Le decimos que al ID 5 se le sacarán los pedidos

            //Calcula el total de registros en la tabla de pedidos para el usuario con ID 5.
            $pedidos = (new Pedido())->getTotalRegistersByUserQueryBuilder($id); //Se le pasa el ID 5

            //Mostrar en Postman
            return response()->json([
                'user_id' => $id, //Va a mostrar el ID 5
                'data' => $pedidos, //Va a mostrar el total de pedidos del ID 5
                'status' => 200
            ], 200);
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    public function ejercicio7()
    {
        //todos los pedidos ($) junto con usuarios de forma descendente según el total del pedido
        $order_pedidos = (new Pedido())->getTotalAllPedidosByOrderDesc();

        //Mostrar en Postman
            return response()->json([
                'data' => $order_pedidos,
                'status' => 200
            ], 200);

        try {
        } catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    public function ejercicio8(){
        try{
            //Suma total del campo "total" en la tabla de pedidos ($)
            $suma_pedidos = (new Pedido())->getSumaTotalPedidosQueryBuilder();

            //Mostrar en Postman
            return response()->json([
                'message' => 'Suma total de pedidos',
                'data' => $suma_pedidos,
                'status' => 200
            ], 200);

        }catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    public function ejercicio9(){
        try{
            //Obteniendo el pedido más barato de todos ordenándolo por ASC y sacar el primero
            $pedido_economico = (new Pedido())->getCheapPedidoWithUserNameQueryBuilder();

            //Mostrar en Postman
            return response()->json([
                'message' => 'Pedido más económico',
                'data' => $pedido_economico,
                'status' => 200
            ], 200);

        }catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }

    public function ejercicio10(){
        try{
            //Sacando el Producto, Cantidad y Total de pedido agrupándolos por usuario alfabéticamente
            $pedidos = (new Pedido())->getProductCantTotalOfPedidoQueryBuilder();

            //Mostrar en Postman
            return response()->json([
                'data' => $pedidos,
                'status' => 200
            ], 200);

        }catch (Exception $error) {
            return response()->json([
                'error' => $error->getMessage()
            ]);
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class Pedido extends Model
{
    //MODELO DE PEDIDO
    protected $fillable = [
        'producto',
        'cantidad',
        'total',
        'user_id'
    ];

    //le declaramos que este modelo tiene una relación el usuario
    public function user()
    {
        return $this->belongsTo(User::class); //belongsTo le dice a Laravel que este user_id va a salir del usuario que ejecutó esta petición
    }

    //public function getAllPedidosWithAuthorsQueryBuilder()*/
    /*public static function getAllPedidos()
    {
        return  DB::table('pedidos')->join('users', 'pedidos.user_id', '=', 'users.id')
            ->select('pedidos.*', 'users.name as author')->get();
    }*/

    //Utilizando QueryBuilder
    //Ejercicio 6
    public function getTotalRegistersByUserQueryBuilder($id){
        return DB::table('pedidos')->where('user_id', $id)->count();
    }

    //Ejercicio 7
    public function getTotalAllPedidosByOrderDesc(){
        return DB::table('pedidos')->join('users','pedidos.user_id','=','users.id')
        ->select(//todos los datos que aparecerán en pantalla
            'pedidos.id',
            'pedidos.producto',
            'pedidos.cantidad',
            'pedidos.total',
            'users.name',
            'users.email',
            'users.phone'
        )->orderBy('pedidos.total', 'DESC')->get();//Obtiene el pedido en orden Descendente
    }

    //Ejercicio 8
    public function getSumaTotalPedidosQueryBuilder(){
        return DB::table('pedidos')->sum('total');
    }

    //Ejercicio 9
    public function getCheapPedidoWithUserNameQueryBuilder(){
        return DB::table('pedidos')->join('users','pedidos.user_id','=','users.id')
        ->select(//todos los datos que aparecerán en pantalla
            'pedidos.id',
            'pedidos.producto',
            'pedidos.cantidad',
            'pedidos.total',
            'users.name',
            'users.email'
        )->orderBy('pedidos.total','ASC')//De primer lugar el más barato
        ->first();//Se muestra solo un registro
    }

    //Ejercicio 10
    public function getProductCantTotalOfPedidoQueryBuilder(){
        return DB::table('pedidos')->join('users','pedidos.user_id','=','users.id')
        ->select(//todos los datos que aparecerán en pantalla
            'users.name',
            'users.email',
            'pedidos.producto',
            'pedidos.cantidad',
            'pedidos.total'
        )->orderBy('users.name','ASC')//Se agrupan de forma ascendente (alfabéticamente) por usuario
        ->get();
    }

}

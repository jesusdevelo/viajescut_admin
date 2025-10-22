<?php

namespace App\Http\Controllers;

use Exception;
use GuzzleHttp\Exception\ConnectException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{

    private $url_administradores;

    public function __construct(){
        $this->url_administradores="http://127.0.0.1:8000/api/administradores";
    }

     
    public function listar(){

        try{
            $respuesta=Http::get($this->url_administradores);
            //dd($respuesta->object());
            $resultado=$respuesta->object();
            return view('/admin/index')->with('administradores',$resultado->data);
        }catch(ConnectException $e){
            return redirect()->back()->with('error','no fue posible establecer conexion'.$e->getMessage());
        }catch(Exception $e){
            return redirect()->back()->with('error','Error en la consulta'.$e->getMessage());
        }
    }

    public function crear(){
        return view('/admin/create');
    }

    public function guardar(Request $req ){

       //dd($req->all());
       try{
        $respuesta= http::post($this->url_administradores,
        [
                'nombre'=>$req->nombre,
                'correo'=>$req->correo,
                'telefono'=>$req->telefono,
                'imagen'=>"imagenes/administradores/imagen_default.jpg",
                'password'=>$req->password,
                'estado'=>'ACTIVO',
        ]);
        dd($respuesta->object());
       }catch(Exception $e){
        return ''.$e->getMessage();
       }
        


    //    DB::beginTransaction();
    //    try{
    //         $id=DB::table('administrador')->insertGetId([
    //             'nombre'=>$req->nombre,
    //             'correo'=>$req->correo,
    //             'telefono'=>$req->telefono,
    //             'imagen'=>"imagenes/administradores/imagen_default.jpg",
    //             'password'=>$req->password,
    //             'estado'=>'ACTIVO',
    //         ]);
    //         if($id>0){
    //             if($req->hasFile('imagen')){
    //                 $imagen = $req->imagen;
    //                 $extension = $imagen->extension();
    //                 $nuevo_nombre = "administrador_".$id.".".$extension;
    //                 $ruta = $imagen->storeAs('imagenes/administradores/', $nuevo_nombre,'public');
    //                 DB::table('administrador')->where('id_admin',$id)->update([
    //                     'imagen'=> asset('storage/'.$ruta)
    //                 ]);
    //             }
    //         }
    //         DB::commit();
    //         return redirect('/admin/index')->with('mensaje','agregado correctamente');
    //     }catch(Exception $e){
    //         DB::rollBack();
    //         return $e->getMessage();
    //         }
    }
}

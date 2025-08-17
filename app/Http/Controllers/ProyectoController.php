<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
  
    public function index()
    {
        $proyectos = \App\Models\Proyecto::obtenerTodos();
        return view('proyectos.index', compact('proyectos'));
    }


    public function create()
    {
        return view('proyectos.create');
    }

  
    public function store(Request $request)
    {
     
        return redirect('/proyectos')->with('success', 'Proyecto creado (simulado)');
    }

  
    public function show($id)
    {
        $proyecto = Proyecto::obtenerPorId($id);
        if (!$proyecto) {
            abort(404);
        }
        return view('proyectos.show', compact('proyecto'));
    }

  
    public function edit($id)
    {
        $proyecto = Proyecto::obtenerPorId($id);
        if (!$proyecto) {
            abort(404);
        }
        return view('proyectos.edit', compact('proyecto'));
    }

 
    public function update(Request $request, $id)
    {
     
        return redirect('/proyectos')->with('success', 'Proyecto actualizado (simulado)');
    }

   
    public function delete($id)
    {
        $proyecto = Proyecto::obtenerPorId($id);
        if (!$proyecto) {
            abort(404);
        }
        return view('proyectos.delete', compact('proyecto'));
    }

   
    public function destroy($id)
    {
        
        return redirect('/proyectos')->with('success', 'Proyecto eliminado (simulado)');
    }
}
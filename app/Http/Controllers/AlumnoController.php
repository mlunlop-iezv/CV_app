<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class AlumnoController extends Controller
{
    /**
     * Listado de alumnos
     * Recupera todos los alumnos de la base de datos y retorna la vista principal.
     */
    public function index(): View
    {
        $alumnos = Alumno::all();
        $array = ['alumnos' => $alumnos];
        return view('alumnos.index', $array);
    }

    /**
     * Formulario de creacion
     * Muestra la vista con el formulario para registrar un nuevo alumno.
     */
    public function create(): View
    {
        return view('alumnos.create');
    }

    /**
     * Guardar alumno
     * Valida los datos del formulario, sube la foto si existe y crea el registro en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre'    => 'required|min:3|max:100|string',
            'apellidos' => 'required|min:3|max:100|string',
            'correo'    => 'required|email|max:100|unique:alumnos',
            'telefono'  => 'nullable|string|max:20',
            'fecha_nacimiento' => 'nullable|date',
            'nota_media' => 'nullable|numeric|min:0|max:10',
            'experiencia' => 'nullable|string',
            'formacion'     => 'nullable|string',
            'habilidades' => 'nullable|string',
            'fotografia'  => 'nullable|image|max:2048',
        ]);

        $result = false;
        $alumno = new Alumno($request->all());

        try {
            $result = $alumno->save();

            $path = $this->subirFoto($request, $alumno->id);
            $alumno->fotografia = $path;

            $result = $alumno->save();
            $message = 'El nuevo alumno ha sido añadido.';

        } catch (UniqueConstraintViolationException $e) {
            $message = 'Ya existe un alumno con ese correo electrónico.';
        } catch (QueryException $e) {
            $message = 'Error: Campos obligatorios (nombre, apellidos, correo) no pueden estar vacíos.';
        } catch (\Exception $e) {
            $message = 'Se ha producido un error, en caso de que persista, consulte al administrador.';
        }

        $messageArray = ['general' => $message];

        if ($result) {
            return redirect()->route('main.index')->with($messageArray);
        } else {
            return back()->withInput()->withErrors($messageArray);
        }
    }

    /**
     * Subir archivo de imagen
     * Guarda la fotografia en el disco local renombrandola con el ID del alumno.
     */
    private function subirFoto(Request $request, $id)
    {
        $path = null;
        if ($request->hasFile('fotografia') && $request->file('fotografia')->isValid()) {

            $image = $request->file('fotografia');
            $fileName = $id . '.' . $image->getClientOriginalExtension();

            $path = $image->storeAs('fotos_cv', $fileName, 'local');
        }
        return $path;
    }

    /**
     * Ver detalles del alumno
     * Muestra la vista con la informacion completa de un alumno especifico.
     */
    public function show(Alumno $alumno): View
    {
        $year = Carbon::now()->year;
        return view('alumnos.show', ['alumno' => $alumno, 'year' => $year]);
    }

    /**
     * Formulario de edicion
     * Muestra la vista para modificar los datos de un alumno existente.
     */
    public function edit(Alumno $alumno)
    {
        return view('alumnos.edit', ['alumno' => $alumno]);
    }

    /**
     * Actualizar alumno
     * Valida los cambios, gestiona la actualizacion o borrado de la foto y actualiza la base de datos.
     */
    public function update(Request $request, Alumno $alumno)
    {
        $request->validate([
            'nombre'    => 'required|min:3|max:100|string',
            'apellidos' => 'required|min:3|max:100|string',
            'correo'    => ['required', 'email', 'max:100', Rule::unique('alumnos')->ignore($alumno->id)],
            'telefono'  => 'nullable|string|max:20',
            'fecha_nacimiento' => 'nullable|date',
            'nota_media' => 'nullable|numeric|min:0|max:10',
            'experiencia' => 'nullable|string',
            'formacion'     => 'nullable|string',
            'habilidades' => 'nullable|string',
            'fotografia'  => 'nullable|image|max:2048',
        ]);

        $result = false;

        if ($request->delete_fotografia == 'delete') {
            $this->borrarFoto($alumno);
            $alumno->fotografia = null;
        }

        try {
            $path = $this->subirFoto($request, $alumno->id);
            if ($path != null) {
                $this->borrarFoto($alumno);
                $alumno->fotografia = $path;
            }

            $result = $alumno->update($request->except('fotografia', 'delete_fotografia'));
            $message = 'El alumno ha sido actualizado.';

        } catch (UniqueConstraintViolationException $e) {
            $message = 'Ya existe otro alumno con ese correo electrónico.';
        } catch (QueryException $e) {
            $message = 'Error: Campos obligatorios no pueden estar vacíos.';
        } catch (\Exception $e) {
            $message = 'Se ha producido un error, en caso de que persista, consulte al administrador: ' . $e->getMessage();
        }

        $messageArray = ['general' => $message];

        if ($result) {
            return redirect()->route('main.index', $alumno->id)->with($messageArray);
        } else {
            return back()->withInput()->withErrors($messageArray);
        }
    }

    /**
     * Eliminar alumno
     * Borra el registro del alumno de la base de datos y elimina su foto asociada.
     */
    public function destroy(Alumno $alumno)
    {
        try {
            $this->borrarFoto($alumno);

            $result = $alumno->delete();
            $message = 'El alumno ha sido eliminado.';

        } catch (\Exception $e) {
            $result = false;
            $message = 'El alumno no ha podido ser eliminado.';
        }

        $messageArray = ['general' => $message];

        if ($result) {
            return redirect()->route('main.index')->with($messageArray);
        } else {
            return back()->withInput()->withErrors($messageArray);
        }
    }

    /**
     * Borrar archivo fisico
     * Elimina el archivo de la fotografia del almacenamiento local si existe.
     */
    private function borrarFoto(Alumno $alumno)
    {
        if ($alumno->fotografia && Storage::disk('local')->exists($alumno->fotografia)) {
            Storage::disk('local')->delete($alumno->fotografia);
        }
    }

    /**
     * Servir imagen protegida
     * Retorna el archivo de imagen desde el almacenamiento local para ser visualizado.
     */
    public function mostrarFoto(Alumno $alumno)
    {
        if ($alumno->fotografia && Storage::disk('local')->exists($alumno->fotografia)) {

            return Storage::disk('local')->response($alumno->fotografia);
        }

        abort(404, 'Imagen no encontrada.');
    }
}

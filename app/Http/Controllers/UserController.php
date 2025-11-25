<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

/**
 * UserController
 * Contiene métodos CRUD para usuarios y endpoints de estadísticas.
 */
class UserController extends Controller
{
    /**
     * Listar todos los usuarios.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Mostrar un usuario por id.
     */
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        return $user;
    }

    /**
     * Actualizar usuario.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|nullable|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->has('name')) $user->name = $request->name;
        if ($request->has('email')) $user->email = $request->email;
        if ($request->filled('password')) $user->password = $request->password;

        $user->save();

        return response()->json(['message' => 'Usuario actualizado', 'user' => $user]);
    }

    /**
     * Eliminar usuario.
     */
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        $user->delete();
        return response()->json(['message' => 'Usuario eliminado']);
    }

    /**
     * Estadísticas: usuarios registrados por día (últimos 30 días por ejemplo).
     */
    public function statsByDay()
    {
        $rows = User::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $rows;
    }

    /**
     * Estadísticas: usuarios en los últimos 7 días (por día).
     */
    public function statsByWeek()
    {
        $rows = User::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $rows;
    }

    /**
     * Estadísticas por mes (usuarios por mes en el año actual).
     */
    public function statsByMonth()
    {
        $rows = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        return $rows;
    }
}

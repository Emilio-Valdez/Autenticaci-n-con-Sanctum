<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // REGISTER: Crea el usuario y da la pulsera (token)
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed', // Requiere un campo 'password_confirmation' en el front
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // MAGIA: Si el correo es admin@admin.com, es admin. Si no, es cliente.
            'rol' => $request->email === 'admin@admin.com' ? 'admin' : ($request->email === 'editor@editor.com' ? 'editor' : 'cliente')
        ]);

        $token = $user->createToken('auth-token')->plainTextToken; // Genera la pulsera
        return response()->json(['token' => $token, 'user' => $user], 201);
    }

    // LOGIN: Revisa credenciales y da la pulsera
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Si no existe o la contraseña está mal, retorna error 401
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $token = $user->createToken('auth-token')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $user], 200);
    }

    // LOGOUT: Quita la pulsera (borra el token)
    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Cierre de sesión exitoso'], 200);
    }

    // ME: Devuelve los datos de quien trae la pulsera puesta
    public function me(Request $request) 
    {
        $user = $request->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'rol' => $user->rol,
            'permisos' => [
                'crear' => \Illuminate\Support\Facades\Gate::allows('crear-producto'),
                'editar' => \Illuminate\Support\Facades\Gate::allows('editar-producto'),
                'eliminar' => \Illuminate\Support\Facades\Gate::allows('eliminar-producto'),
            ],
        ]);
    }
}
<?php
namespace App\Services;

use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserService
{
    public function create(array $data): array {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'lastname' => $data['lastname'],
                'email'    => $data['email'],
                'phone'    => $data['phone'],
                'password' => Hash::make($data['password'])
            ]);

            $clientRole = Role::find('CLIENT');
            if(!$clientRole) {
                throw new Exception('El rol de cliente no existe');
            }

            $user->roles()->attach($clientRole->id);
            $token = JWTAuth::fromUser($user);
            return [
                'token' => 'Bearer '. $token,
                'user' => [
                    'id'       => $user->id,
                    'email'    => $user->email,
                    'phone'    => $user->phone,
                    'name'     => $user->name,
                    'lastname' => $user->lastname,
                    'image'    => $user->image,
                    'notification_token' => $user->notification_token,
                    'roles' => $user->roles->map(function ($role) {
                        return [
                            'id' => $role->id,
                            'name' => $role->name,
                            'route' => $role->route,
                            'image' => $role->image
                        ];
                    })
                ]
            ];
        });
    }

    public function login(array $data) {
        $user = User::where('email', $data['email'])->first();
        if(!$user || !Hash::check($data['password'], $user->password)) {
            throw new HttpException(404, 'El usuario no existe o la contraseña es incorrecta');
        }
        $token = JWTAuth::fromUser($user);
        return [
            'token' => 'Bearer '. $token,
            'user' => [
                'id'       => $user->id,
                'email'    => $user->email,
                'phone'    => $user->phone,
                'name'     => $user->name,
                'lastname' => $user->lastname,
                'image'    => $user->image ? url($user->image) : $user->image,
                'notification_token' => $user->notification_token,
                'roles' => $user->roles->map(function ($role) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                        'route' => $role->route,
                        'image' => $role->image
                    ];
                })
                // 'roles' => $user->roles()->pluck('name') // Retorna un arreglo de solamente nombres de rol
            ]
        ];
    }

    public function findById(int $id): ?User
    {
        return User::with('roles')->findOrFail ($id);
    }

    public function update(int $id, UpdateUserRequest $request)
    {
        // DB::transaction -> Hacer mas operaciones en la bd
        return DB::transaction( function () use($id, $request) {
            $user = User::with('roles')->findOrFail ($id);
            if($request->filled('name'))
            {
                $user->name = $request->input('name');
            }

            if($request->filled('lastname'))
            {
                $user->lastname = $request->input('lastname');
            }

            if($request->filled('phone'))
            {
                $user->phone = $request->input('phone');
            }

            // Guardar imagen en store public y guardar ruta de la imagen en bd
            if($request->hasFile('image'))
            {
                $file = $request->file('image');
                $path = $file->store("users/{$user->id}", 'public');
                $user->image = url("storage/{$path}");
            }
            $user->save();
            $user->image = url($user->image);
            return $user;
        });
    }
}

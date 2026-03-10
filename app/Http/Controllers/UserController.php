<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        return view('pages.users.index');
    }

    public function data(Request $request)
{
    // Base query → ONLY users
    $query = User::with('roles'); // eager load roles

    // Search
    $searchValue = $request->input('search.value');
    if ($searchValue) {
        $query->where(function ($q) use ($searchValue) {
            $q->where('name', 'like', "%{$searchValue}%")
              ->orWhere('email', 'like', "%{$searchValue}%")
              ->orWhere('phone', 'like', "%{$searchValue}%");
        });
    }

    // Total records (all users)
    $recordsTotal = User::count();

    // Filtered records
    $recordsFiltered = $query->count();

    // Ordering
    $columns = ['id', 'name', 'phone', 'email', 'active'];
    $orderColumnIndex = $request->input('order.0.column', 0);
    $orderDir = $request->input('order.0.dir', 'desc');
    $orderColumn = $columns[$orderColumnIndex] ?? 'id';

    // Pagination
    $start  = $request->input('start', 0);
    $length = $request->input('length', 10);

    $users = $query
        ->orderBy($orderColumn, $orderDir)
        ->skip($start)
        ->take($length)
        ->get();

    // Map users with roles
    $data = $users->map(function ($user) {
        return [
            'id'     => $user->id,
            'name'   => $user->name,
            'mobile'  => $user->mobile,
            'email'  => $user->email,
            'active' => $user->active,
            'roles'  => $user->roles->pluck('name')->join(', '), // roles as comma separated
        ];
    });

    // Response
    return response()->json([
        'draw'            => intval($request->input('draw')),
        'recordsTotal'    => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data'            => $data,
    ]);
}


    public function updateStatus(Request $request, User $user)
    {
        $status = $request->input('status'); // 'active' or 'inactive'

        $user->update([
            'active' => $status === 'active'
        ]);

        return response()->json([
            'success' => true,
            'status' => $status
        ]);
    }

     public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'mobile'   => 'nullable|string|unique:users,mobile',
            'password' => 'required|string|min:6',
        ]);

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'mobile'   => $request->mobile,
                'password' => Hash::make($request->password),
                'active'   => true,
            ]);

            return response()->json(['message' => 'User added successfully', 'user' => $user], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
            return response()->json(['message' => 'User deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }
}

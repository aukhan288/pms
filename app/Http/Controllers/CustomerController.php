<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        return view('pages.customers.index');
    }

    public function data(Request $request)
    {
        // Base query → ONLY leads
        $query = Customer::where('stage', 'customer');

        // Search
        $searchValue = $request->input('search.value');
        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                ->orWhere('email', 'like', "%{$searchValue}%")
                ->orWhere('phone', 'like', "%{$searchValue}%");
            });
        }

        // Total records (only leads)
        $recordsTotal = Customer::where('stage', 'lead')->count();

        // Filtered records
        $recordsFiltered = $query->count();

        // Ordering
        $columns = ['id', 'name', 'phone', 'email', 'address1'];
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'desc');
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';

        // Pagination
        $start  = $request->input('start', 0);
        $length = $request->input('length', 10);

        $data = $query
            ->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
}

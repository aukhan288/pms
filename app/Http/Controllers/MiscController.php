<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;


class MiscController extends Controller
{
    public function relData(Request $request)
{
    $type   = $request->type;   // lead | customer | project
    $search = $request->q;

    // lead & customer → consents
    if (in_array($type, ['lead', 'customer'])) {

        $query = DB::table('consents')
            ->where('stage', $type)
            ->select('id', 'name', 'phone', 'email','building','postcode', 'address1', 'city');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        return response()->json(
            $query->limit(20)->get()->map(fn ($r) => [
                'id'      => $r->id,
                'text'    => "{$r->name} | {$r->phone} | {$r->city}",
                'name'    => $r->name,
                'phone'   => $r->phone,
                'email'   => $r->email,
                'postcode' => $r->postcode,
                'building' => $r->building,
                'address1' => $r->address1,
                'city'    => $r->city,
                'phone_number'    => $r->phone,
            ])
        );
    }

    // project → stages
    if ($type === 'project') {

        $query = DB::table('stages')
            ->select('id', 'name', 'reference_no', 'status');

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%");
        }

        return response()->json(
            $query->limit(20)->get()->map(fn ($r) => [
                'id'   => $r->id,
                'text' => "{$r->reference_no} | {$r->name}",
                'name' => $r->name,
            ])
        );
    }

    return response()->json([]);
}

}

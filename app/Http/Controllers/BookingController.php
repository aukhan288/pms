<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Lead;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index()
    {
        return view('pages.bookings.index');
    }

    public function data(Request $request, $id = null)
{
    // Base query
    $query = Booking::with('bookedBy', 'assignees');

    if ($id) {
        $query->where('related_id', $id);
    }

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */
    $searchValue = $request->input('search.value');

    if ($searchValue) {
        $query->where(function ($q) use ($searchValue) {
            $q->where('id', 'like', "%{$searchValue}%")
              ->orWhere('status', 'like', "%{$searchValue}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Total records
    |--------------------------------------------------------------------------
    */
    $recordsTotal = Booking::when($id, function ($q) use ($id) {
        $q->where('related_id', $id);
    })->count();

    /*
    |--------------------------------------------------------------------------
    | Filtered records
    |--------------------------------------------------------------------------
    */
    $recordsFiltered = $query->count();

    /*
    |--------------------------------------------------------------------------
    | Ordering
    |--------------------------------------------------------------------------
    */
    $columns = ['id', 'status'];

    $orderColumnIndex = $request->input('order.0.column', 0);
    $orderDir = $request->input('order.0.dir', 'desc');
    $orderColumn = $columns[$orderColumnIndex] ?? 'id';

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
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




    public function store(Request $request)
    {
        
        $request->validate([
            'booking_type'   => 'required',
            'customer_name'  => 'required',
            'booking_date'   => 'required|date',
            'attachments.*'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);
        // Prepare data
        $data = $request->only([
            'booking_type',
            'related_to',
            'related_id',
            'customer_name',
            'address',
            'phone_number',
            'booking_date',
            'time_slot',
            'description',
        ]);
         
        $data['booked_by'] = auth()->id();
        $data['measures'] = json_encode($request->measures);
        $data['notify_sms'] = $request->notify_sms ? true : false;
        $data['notify_whatsapp'] = $request->notify_whatsapp ? true : false;
        $data['notify_email'] = $request->notify_email ? true : false;

        // attachments
        if ($request->hasFile('attachments')) {
            $files = [];
            foreach ($request->file('attachments') as $file) {
                $files[] = $file->store('bookings', 'public');
            }
            $data['attachments'] = json_encode($files);
        }
       
        Booking::create($data);

        return response()->json(['message' => 'Booking created successfully']);
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return response()->json($booking);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'booking_type'   => 'required',
            'customer_name'  => 'required',
            'booking_date'   => 'required|date',
            'attachments.*'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        $booking = Booking::findOrFail($id);

        $data = $request->only([
            'booking_type',
            'booking_type',
            'booked_by',
            'related_to',
            'related_id',
            'customer_name',
            'address',
            'phone_number',
            'booking_date',
            'time_slot',
            'description',
        ]);

        $data['measures'] = json_encode($request->measures);
        $data['notify_sms'] = $request->notify_sms ? true : false;
        $data['notify_whatsapp'] = $request->notify_whatsapp ? true : false;
        $data['notify_email'] = $request->notify_email ? true : false;

        // keep old files + new files
        $oldFiles = json_decode($booking->attachments, true) ?? [];

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $oldFiles[] = $file->store('bookings', 'public');
            }
        }

        $data['attachments'] = json_encode($oldFiles);

        $booking->update($data);

        return response()->json(['message' => 'Booking updated successfully']);
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // delete attachments
        if ($booking->attachments) {
            foreach (json_decode($booking->attachments) as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $booking->delete();

        return response()->json(['message' => 'Booking deleted successfully']);
    }


   public function updateStatus(Request $request, Booking $booking)
{
    $request->validate([
        'status' => 'required|integer|in:1,2,3,4',
    ]);

    // Update booking status ONCE
    $booking->update([
        'status' => (int) $request->status,
    ]);

    // When status = Qualified (3), convert Lead → Customer
    if (
        (int) $request->status === 3 &&
        $booking->related_to === 'lead' &&
        $booking->related_id
    ) {
        Lead::where('id', $booking->related_id)
            ->update(['stage' => 'customer']);
    }

    return response()->json([
        'success' => true,
        'message' => 'Booking status updated successfully',
    ]);
}

    public function assign(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'assignees'  => 'nullable|array'
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        // Sync assignees (many-to-many)
        $booking->assignees()->sync($request->assignees ?? []);

        return response()->json([
            'message' => 'Team members assigned successfully!'
        ]);
    }
}

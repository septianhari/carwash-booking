<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $r)
    {
        //
        $q = Booking::with([
        'user:id,name,phone',
        'vehicle:id,user_id,brand,model,plate_no,color',
        'package:id,name,price',
        'addons'
        ]);

        if ($r->status) $q->where('status',$r->status);
        if ($r->date) $q->whereDate('scheduled_date',$r->date);
        if ($r->q) {
        $search = $r->q;
        $q->where(function($qq) use ($search){
            $qq->whereHas('vehicle', fn($v)=>$v->where('plate_no','like',"%$search%"))
            ->orWhereHas('user', fn($u)=>$u->where('name','like',"%$search%"));
        });
        }

        return BookingResource::collection($q->latest()->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $req)
    {
        //
         $v = $req->validated();

        // pastikan vehicle milik user
        $vehicle = \App\Models\Vehicle::where('id',$v['vehicle_id'])
        ->where('user_id',$v['user_id'])->firstOrFail();

        // validasi slot sederhana: (opsional) hindari dobel jam untuk kendaraan sama
        $exists = \App\Models\Booking::where('vehicle_id', $vehicle->id)
        ->whereDate('scheduled_date', $v['scheduled_date'])
        ->whereTime('scheduled_time', $v['scheduled_time'])
        ->exists();
        abort_if($exists, 422, 'Slot sudah terpakai untuk kendaraan ini.');

        $booking = \App\Models\Booking::create([
        'user_id'=>$v['user_id'],
        'vehicle_id'=>$vehicle->id,
        'wash_package_id'=>$v['wash_package_id'],
        'scheduled_date'=>$v['scheduled_date'],
        'scheduled_time'=>$v['scheduled_time'],
        'status'=>'pending',
        'note'=>$v['note'] ?? null,
        ]);

        // addons snapshot
        if (!empty($v['addon_ids'] ?? [])) {
        $addons = \App\Models\Addon::whereIn('id',$v['addon_ids'])->get();
        foreach ($addons as $ad) {
            $booking->addons()->attach($ad->id, ['price'=>$ad->price,'quantity'=>1]);
        }
        }

        $booking->load(['package','addons']);
        $booking->recalcTotals((bool)($v['with_tax'] ?? false));
        $booking->save();

        $booking->load(['user','vehicle','package','addons']);
        
        return new \App\Http\Resources\BookingResource($booking);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking) 
        //
    {
        $booking->load(['user','vehicle','package','addons']);
        
        return new \App\Http\Resources\BookingResource($booking);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(UpdateBookingStatusRequest $req, $booking)
    {
        //
        $booking->status = $req->validated()['status'];
        $booking->save();
        $booking->load(['user','vehicle','package','addons']);
        
        return new \App\Http\Resources\BookingResource($booking);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
        $booking->addons()->detach();
        $booking->delete();
        
        return response()->json(['message'=>'deleted']);
    }

    public function updateProof(Request $r, Booking $booking)
    {
        //
        $r->validate(['proof'=>['required','file','mimes:jpg,jpeg,png,pdf','max:2048']]);
        $path = $r->file('proof')->store('proofs','public'); // php artisan storage:link
        $booking->proof = $path; $booking->save();
        $booking->load(['user','vehicle','package','addons']);
        return new \App\Http\Resources\BookingResource($booking);
    }

}

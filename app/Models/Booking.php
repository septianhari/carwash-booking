<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Booking extends Model
{
    //
    use HasFactory;

     protected $fillable = [
      'user_id','vehicle_id','wash_package_id',
      'scheduled_date','scheduled_time','status',
      'sub_total','tax_total','grand_total','proof','note'
    ];
    protected $casts = [
      'scheduled_date' => 'date',
      'scheduled_time' => 'datetime:H:i',
    ];
    public function user(){ return $this->belongsTo(User::class); }
    public function vehicle(){ return $this->belongsTo(Vehicle::class); }
    public function package(){ return $this->belongsTo(WashPackage::class,'wash_package_id'); }
    public function addons(){
      return $this->belongsToMany(Addon::class,'booking_addon')
          ->withPivot(['price','quantity'])->withTimestamps();
    }
    public function getProofAttribute($v){ return $v ? url(Storage::url($v)) : null; }

    // helper hitung total (PPN opsional
    public function recalcTotals(bool $withTax=false): void {
        $addonsTotal = $this->addons->sum(fn($a)=> $a->pivot->price * $a->pivot->quantity);
        $sub = (int)($this->package->price ?? 0) + $addonsTotal;
        $tax = $withTax ? (int)round($sub*0.11) : 0;
        $this->sub_total=$sub; $this->tax_total=$tax; $this->grand_total=$sub+$tax;
    }
}

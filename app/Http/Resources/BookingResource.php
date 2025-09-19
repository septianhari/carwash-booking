<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    
    public function toArray(Request $request): array {
    return [
      'id'=>$this->id,
      'status'=>$this->status,
      'scheduled'=>[
        'date'=>optional($this->scheduled_date)->format('Y-m-d'),
        'time'=>optional($this->scheduled_time)->format('H:i'),
      ],
      'totals'=>[
        'sub_total'=>$this->sub_total,
        'tax_total'=>$this->tax_total,
        'grand_total'=>$this->grand_total,
      ],
      'proof'=>$this->proof,
      'note'=>$this->note,
      'user'=> $this->whenLoaded('user', fn()=>[
        'id'=>$this->user->id,'name'=>$this->user->name,'phone'=>$this->user->phone
      ]),
      'vehicle'=> $this->whenLoaded('vehicle', fn()=>[
        'id'=>$this->vehicle->id,'brand'=>$this->vehicle->brand,'model'=>$this->vehicle->model,
        'plate_no'=>$this->vehicle->plate_no,'color'=>$this->vehicle->color
      ]),
      'package'=> $this->whenLoaded('package', fn()=>[
        'id'=>$this->package->id,'name'=>$this->package->name,'price'=>$this->package->price
      ]),
      'addons'=> $this->whenLoaded('addons', fn()=> $this->addons->map(fn($a)=>[
        'id'=>$a->id,'name'=>$a->name,'unit_price'=>$a->pivot->price,
        'quantity'=>$a->pivot->quantity,'total'=>$a->pivot->price*$a->pivot->quantity
      ])),
      'created_at'=>optional($this->created_at)->toDateTimeString(),
    ];
  }
}

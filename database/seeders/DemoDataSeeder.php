<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WashPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $users = User::factory()->count(5)->create();
    $users->each(fn($u)=> Vehicle::factory()->count(2)->create(['user_id'=>$u->id]));
    $packages = WashPackage::all(); $addons = Addon::all();

    foreach ($users as $u) {
      $vehicle = $u->vehicles()->inRandomOrder()->first();
      $package = $packages->random();

      $booking = Booking::create([
        'user_id'=>$u->id,'vehicle_id'=>$vehicle->id,'wash_package_id'=>$package->id,
        'scheduled_date'=>now()->addDays(rand(0,3))->toDateString(),
        'scheduled_time'=>now()->setTime(rand(9,17), [0,30][rand(0,1)])->format('H:i:s'),
        'status'=>'pending','note'=>'seeded'
      ]);
      foreach ($addons->random(rand(0,2)) as $ad) {
        $booking->addons()->attach($ad->id,['price'=>$ad->price,'quantity'=>1]);
      }
      $booking->load(['package','addons']);
      $booking->recalcTotals(false); $booking->save();
    }
}

}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Offer;
use App\Models\Category;
use App\Models\Location;

class OfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $offers = Offer::factory()->count(10)->create();

        foreach ($offers as $offer) {
            $categories = Category::inRandomOrder()->limit(5)->get();
            $offer->categories()->sync($categories->pluck('id'));
        }

        $locations = Location::inRandomOrder()->limit(5)->get();
        foreach ($offers as $offer) {
            $offer->location()->associate($locations->random());
            $offer->save();
        }

    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favourite;

class FavouriteController extends Controller
{
    public function toggle($id)
    {
        $fav = Favourite::where('user_id', auth()->id())
                        ->where('product_id', $id)
                        ->first();

        if ($fav) {
            $fav->delete();
            return back()->with('success', 'Removed from favourites.');
        }

        Favourite::create([
            'user_id' => auth()->id(),
            'product_id' => $id
        ]);

        return back()->with('success', 'Added to favourites!');
    }
}
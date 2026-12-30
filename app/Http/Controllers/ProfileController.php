<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Buy;
use App\Models\Invoice;
use App\Models\Profile;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profile = Profile::create([
            'first_name' => Auth::user()->name,
            'user_id' => Auth::user()->id,
        ]);
        return redirect()->route('profiles.show', ['profile' => $profile]);
    }

    /**
     * Display the specified resource.
     *
     * @param Profile $profile
     * @return \Illuminate\Http\Response
     */
    public function show(Profile $profile, Request $request)
    {
        $invoices = [];
        $buys = Buy::with('invoice')
            ->where('user_id', '=', Auth::user()->id)
            ->join('invoices', 'invoices.invoice_id', '=', 'buys.invoice_id')
            ->get();

        foreach ($buys as $buy) {
            $invoices[$buy->invoice_id]['invoice'] = Invoice::find($buy->invoice_id);
            $price = 0.0;
            foreach ($invoices[$buy->invoice_id]['invoice']->buys as $b) {
                $price += Book::find($b->book_id)->price * $b->quantity;
                $price = round($price, 2);
            }

            $invoices[$buy->invoice_id]['price'] = $price;
        }

        $wishlist = [];
        if (isset($profile->wishlist)) {
            $wishlist_ids = array_filter(array_map('intval', explode(", ", $profile->wishlist)));
            $wishlist = Book::whereIn('book_id', $wishlist_ids)->get();
        }

        return view('profiles.show',
            [
                'profile' => $profile,
                'wishlist' => $wishlist,
                'invoices' => $invoices,
            ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Profile $profile
     * @return array|void
     */
    public function update(Request $request, Profile $profile)
    {
        if ($profile->user_id != Auth::user()->id && !Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            return ['status' => 'error', 'message' => Lang::get('dictionary.profile.edit-error')];
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'adress' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return ['status' => 'error', 'message' => Lang::get('dictionary.profile.edit-error')];
        }

        try {
            $profile->first_name = $request->first_name;
            $profile->last_name = $request->last_name;
            $profile->phone = $request->phone;
            $profile->adress = $request->adress;
            $profile->save();
            return ['status' => 'success', 'message' => Lang::get('dictionary.profile.edit-success')];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => Lang::get('dictionary.profile.edit-error')];
        }
    }

    public function add_to_wishlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bookId' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return ['status' => 'error', 'message' => Lang::get('dictionary.book.add-to-wishlist-error')];
        }

        $profile = Profile::where('user_id', Auth::user()->id)->first();
        if ($profile) {
            $wishlist = $profile->wishlist;
            if ($wishlist) {
                $wishlist_array = explode(", ", $wishlist);
                $ok = 1;
                for ($i = 0; $i < sizeof($wishlist_array); $i++)
                    if ($wishlist_array[$i] == $request->bookId) {
                        $ok = 0;
                        break;
                    }
                if ($ok == 1) {
                    $wishlist = $wishlist . ", " . $request->bookId;
                    $profile->wishlist = $wishlist;
                    $profile->save();
                    return ['status' => 'success', 'message' => Lang::get('dictionary.book.add-to-wishlist-success')];
                } else {
                    return ['status' => 'error', 'message' => Lang::get('dictionary.book.add-to-wishlist-already')];
                }
            } else {
                $wishlist = $request->bookId . "";
                $profile->wishlist = $wishlist;
                $profile->save();
                return ['status' => 'success', 'message' => Lang::get('dictionary.book.add-to-wishlist-success')];
            }
        } else {
            $wishlist = $request->bookId . "";
            $profile = Profile::create([
                'first_name' => Auth::user()->name,
                'wishlist' => $wishlist,
                'user_id' => Auth::user()->id,
            ]);
            return ['status' => 'success', 'message' => Lang::get('dictionary.book.add-to-wishlist-success')];
        }
    }
}

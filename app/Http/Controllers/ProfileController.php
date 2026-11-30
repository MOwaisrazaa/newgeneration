<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display the authenticated customer's profile page and order history.
     */
    public function index()
    {
        $user = Auth::user();

        // Order history belonging ONLY to the authenticated customer
        $orders = Order::where('user_id', $user->id)
            ->orWhere(function($query) use ($user) {
                if (!empty($user->email)) {
                    $query->where('billing_address', 'like', '%"email":"' . $user->email . '"%');
                }
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('newgeneration.my-profile', compact('user', 'orders'));
    }

    /**
     * Update customer profile details (Name, Location, Phone).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $request->name,
            'location' => $request->location,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}

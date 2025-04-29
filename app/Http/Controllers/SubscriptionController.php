<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Page;

class SubscriptionController extends Controller
{
    public function subscription(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscription,email',
        ]);

        Subscription::create([
            'email' => $request->email,
        ]);

        return redirect()->to(env('APP_URL'))->with('success', 'Thank you for subscribing!');
    }

    public function show(Request $request)
    {
        $query = Subscription::query();
    
        if ($request->has('search')) {
            $query->where('email', 'like', '%' . $request->search . '%');
        }
    
        $subscriptions = $query->paginate($request->input('per_page', 10)); // Default per page
    
        return view('backend.subscription.index', compact('subscriptions'));
    }
    

}

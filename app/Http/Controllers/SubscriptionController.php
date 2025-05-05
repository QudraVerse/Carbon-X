<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Page;
use Illuminate\Support\Facades\Response;

class SubscriptionController extends Controller
{
    public function update(Request $request, $id)
    {
        $request->validate([
            'Traite' => 'required|in:0,1',
        ]);

        $subscription = Subscription::findOrFail($id);
        $subscription->Traite = $request->input('Traite');
        $subscription->save();

        return redirect()->back()->with('success', 'Subscription updated successfully.');
    }

    public function export(Request $request)
    {
        $query = Subscription::query();
    
        // Filter by search (email)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('email', 'LIKE', "%$search%");
        }
    
        $subscriptions = $query->get();
    
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="subscriptions_export.csv"',
        ];
    
        $columns = ['ID', 'Email', 'Subscribed At','Traite'];
    
        $callback = function () use ($subscriptions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
    
            foreach ($subscriptions as $subscription) {
                fputcsv($file, [
                    $subscription->id,
                    $subscription->email,
                    $subscription->created_at->format('d/m/Y H:i'),
                    $subscription->Traite ? 'Traite' : 'Non traite',
                ]);
            }
    
            fclose($file);
        };
    
        return Response::stream($callback, 200, $headers);
    }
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

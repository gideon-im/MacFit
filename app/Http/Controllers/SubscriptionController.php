<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
   public function createSubscription(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|string',
            'user_id' => 'required|string',
            'bundles_id' => 'required',
            'timestamp' => 'string|max:1000',

        ]);
        $Subscription = new Subscription();
        $Subscription->id = $validated['id'];
        $Subscription->user_id = $validated['user_id'];
        $Subscription->bundles_id = $validated['bundles_id'];
        $Subscription->timestamp = $validated['timestamp'];
        $Subscription->save();
        return response()->json($Subscription);

        try {
            $Subscription->save();
            return response()->json($Subscription);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a Subscription."
            ], 500);
        }
    }

    // Fetch all Subscriptions
    public function fetchSubscriptions()
    {
        try {
            $Subscriptions = Subscription::all();
            return response()->json($Subscriptions);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch Subscriptions."
            ], 500);
        }
    }

    // Fetch a specific Subscription
    public function fetchSubscription($id)
    {
        try {
            $Subscription = Subscription::findOrFail($id);
            return response()->json($Subscription);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch the Subscription.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    //Update Subscription
    public function updateSubscription(Request $request, $id)
    {
        $validated = $request->validate([
            'id' => 'required|string',
            'user_id' => 'required|string',
            'bundles_id' => 'required',
            'timestamp' => 'string|max:1000',

        ]);
        try {
            $Subscription = Subscription::findOrFail($id);
            $Subscription->id = $validated['id'];
            $Subscription->user_id = $validated['user_id'];
            $Subscription->bundles_id = $validated['bundles_id'];
            $Subscription->timestamp = $validated['timestamp'];
            $Subscription->save();
            return response()->json($Subscription);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to Save Subscription.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}

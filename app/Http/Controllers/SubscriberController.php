<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function table()
    {
        $subscribers = Subscriber::getSubscribers();

        return view('admin.subscriber.table', compact('subscribers'));
    }
    
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
    
        if(!$ids || !is_array($ids)){
            return response()->json(['message' => 'No subscribers selected'], 400);
        }
    
        Subscriber::whereIn('id', $ids)->delete();
    
        return response()->json([
            'success' => true,
            'message' => count($ids).' subscriber(s) deleted successfully.'
        ]);
    }    
    
}

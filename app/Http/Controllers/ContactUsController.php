<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientContactUs;

class ContactUsController extends Controller
{

    public function ContactUsTable()
    {
        $client_contacts = ClientContactUs::all();
        return view('admin.contact_us.table', compact('client_contacts'));
    }

    public function deleteClient($id)
    {
        $client = ClientContactUs::find($id);
        if ($client) {
            $client->delete();
            return response()->json(['message' => 'Record deleted successfully']);
        }
        return response()->json(['message' => 'Record not found'], 404);
    }

    public function deleteMultipleClients(Request $request)
    {
        if (!empty($request->ids)) {
            ClientContactUs::whereIn('id', $request->ids)->delete();
            return response()->json(['message' => 'Selected records deleted successfully']);
        }
        return response()->json(['message' => 'No records selected'], 400);
    }
}

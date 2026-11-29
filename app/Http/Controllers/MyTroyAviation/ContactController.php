<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\MyTroyAviation\ContactMessage;
use Illuminate\Validation\ValidationException;
use App\Mail\ContactMessageReply;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Inertia\Inertia;



class ContactController extends Controller
{
    //
    // public function contactIndex(Request $request)
    // {
        
    //     return Inertia::render('MyTroy-Aviation/Contacts/Index', [


    //     ]);
    // }

    /*
    |--------------------------------------------------------------------------
    | CONTACT MESSAGES INDEX
    |--------------------------------------------------------------------------
    */


/*
|--------------------------------------------------------------------------
| FETCH ALL CONTACT MESSAGES
|--------------------------------------------------------------------------
*/

public function contactIndex(Request $request)
{
    $search = $request->input('search');

    $contacts = ContactMessage::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return Inertia::render(
        'MyTroy-Aviation/Contacts/Index',
        [
            'contacts' => $contacts,
            'filters' => [
                'search' => $search,
            ],
            'statistics' => [
                'total' => ContactMessage::count(),
                'new' => ContactMessage::where('status', 'new')->count(),
                'read' => ContactMessage::where('status', 'read')->count(),
                'replied' => ContactMessage::where('status', 'replied')->count(),
                'closed' => ContactMessage::where('status', 'closed')->count(),
            ],
        ]
    );
}


    // public function contactIndex(Request $request)
    // {
    //     $contacts = ContactMessage::query()
    //         ->latest()
    //         ->paginate(15)
    //         ->withQueryString();

    //     return Inertia::render(
    //         'MyTroy-Aviation/Contacts/Index',
    //         [
    //             'contacts' => $contacts,
    //         ]
    //     );
    // }


    /*
    |--------------------------------------------------------------------------
    | STORE CONTACT MESSAGE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // Validate submitted information
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'subject' => [
                'required',
                'string',
                'max:255',
            ],

            'message' => [
                'required',
                'string',
                'max:10000',
            ],
        ]);

        // Store the contact message
        DB::beginTransaction();

        try {

            $contact = ContactMessage::create([
                'user_id' => Auth::id(),

                'name' => $validated['name'],

                'email' => $validated['email'],

                'phone' => $validated['phone'] ?? null,

                'subject' => $validated['subject'],

                'message' => $validated['message'],

                'status' => 'new',
            ]);

            DB::commit();

            Log::info('New Troy Aviation contact enquiry received.', [
                'contact_message_id' => $contact->id,
            ]);

            return redirect()->back()->with(
                'success',
                'Your message has been submitted successfully.'
            );

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Troy Aviation contact submission failed.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->withErrors([
                'contact' => 'Unable to submit your message. Please try again.',
            ]);
        }
    }


/*
|--------------------------------------------------------------------------
| VIEW CONTACT MESSAGE
|--------------------------------------------------------------------------
*/

public function show($id)
{
    $contact = ContactMessage::with([
        'user:id,name,email',
        'repliedBy:id,name',
    ])->findOrFail($id);

    // Automatically mark new messages as read
    if ($contact->status === 'new') {
        $contact->update([
            'status' => 'read',
        ]);
    }

    return response()->json([
        'success' => true,
        'contact' => $contact,
    ]);
}



/*
|--------------------------------------------------------------------------
| REPLY TO CONTACT MESSAGE
|--------------------------------------------------------------------------
*/

public function reply(Request $request, $id)
{
    $validated = $request->validate([
        'reply' => [
            'required',
            'string',
            'max:10000',
        ],
    ]);

    $contact = ContactMessage::findOrFail($id);

    try {

        // Send email to the person who submitted the enquiry
        Mail::to($contact->email)->send(
            new ContactMessageReply(
                $contact,
                $validated['reply']
            )
        );

        // Save reply after successful mail delivery handoff
        $contact->update([
            'admin_reply' => $validated['reply'],
            'status' => 'replied',
            'replied_at' => now(),
            'replied_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply sent successfully.',
            'contact' => $contact->fresh(),
        ]);

    } catch (\Throwable $e) {

        Log::error('Contact message reply failed.', [
            'contact_id' => $contact->id,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to send the email reply. Please check your mail configuration and try again.',
        ], 500);
    }
}



/*
|--------------------------------------------------------------------------
| DELETE CONTACT MESSAGE
|--------------------------------------------------------------------------
*/

public function destroy($id)
{
    $contact = ContactMessage::findOrFail($id);

    $contact->delete();

    return response()->json([
        'success' => true,
        'message' => 'Contact message deleted successfully.',
    ]);
}



}

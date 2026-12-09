<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $ticketQuery = strtoupper(trim((string) $request->query('tiket', '')));
        $trackedMessage = null;

        if ($ticketQuery !== '') {
            $trackedMessage = ContactMessage::query()
                ->where('ticket_code', $ticketQuery)
                ->first();
        }

        return view('contact.index', compact('ticketQuery', 'trackedMessage'));
    }

    public function store(StoreContactRequest $request)
    {
        // Silent drop if honeypot was filled by automated spam bot
        if ($request->filled('website_url_hp')) {
            return redirect()->route('contact.index')
                ->with('success', 'Terima kasih, pesan Anda telah berhasil dikirim. Kami akan menindaklanjuti pesan Anda secepatnya.');
        }

        $message = ContactMessage::create($request->validated());

        return redirect()->route('contact.index')
            ->with('ticket_code', $message->ticket_code)
            ->with('success', "Terima kasih, pesan Anda telah berhasil dikirim dengan nomor tiket {$message->ticket_code}. Simpan nomor ini untuk memantau status tindak lanjut.");
    }
}

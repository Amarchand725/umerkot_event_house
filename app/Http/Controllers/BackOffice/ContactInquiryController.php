<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(): View
    {
        $contactInquiries = ContactInquiry::query()
            ->latest()
            ->paginate(20);

        return view('back-office.contact-inquiries.index', [
            'title' => 'Contact Inquiries',
            'contactInquiries' => $contactInquiries,
        ]);
    }

    public function update(Request $request, ContactInquiry $contactInquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,replied'],
            'reply_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $contactInquiry->status = $data['status'];
        $contactInquiry->reply_notes = $data['reply_notes'] ?? null;
        $contactInquiry->replied_at = $data['status'] === 'replied' ? now() : null;
        $contactInquiry->save();

        return back()->with('success', 'Contact inquiry follow-up status updated.');
    }
}

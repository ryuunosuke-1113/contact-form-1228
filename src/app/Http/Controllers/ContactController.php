<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function confirm(ContactRequest $request)
    {
        $data = $request->validated();
        return view('contact.confirm', compact('data'));
    }

    public function send(ContactRequest $request)
    {
        Contact::create($request->validated());
        return redirect()->route('contact.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }
    public function adminIndex(Request $request)
{
    $keyword = $request->input('keyword');

    $query = Contact::query();

    if (!empty($keyword)) {
        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('email', 'like', "%{$keyword}%")
              ->orWhere('message', 'like', "%{$keyword}%");
        });
    }

    $contacts = $query->latest()->paginate(10);

    return view('admin.contacts.index', compact('contacts', 'keyword'));
}
}

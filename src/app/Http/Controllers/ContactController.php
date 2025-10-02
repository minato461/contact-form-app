<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $contactData = session('contact_data');
        return view('index', compact('categories', 'contactData'));
    }

    public function confirm(ContactRequest $request)
    {
        $contact = $request->only([
        'category_id', 'first_name', 'last_name', 'gender', 'email',
        'tel', 'address', 'building', 'detail'
        ]);
        $request->session()->put('contact_data', $contact);

        $category = Category::find($contact['category_id']);

        return view('confirm', [
            'contact' => $contact,
            'category' => $category,
        ]);
    }

    public function store(ContactRequest $request)
    {
        $contact = session('contact_data');

        if (!$contact) {
            return redirect()->route('contact.index');
    }

        Contact::create($contact);

        session()->forget('contact_data');

        return redirect()->route('contact.thanks');
    }
}

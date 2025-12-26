<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index() {
        return view('index');
    }
    public function Contact() {
        return view('contact');
    }

    public function store(Request $request) {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required'
        ]);

        Contact::create($request->all());
        return redirect()->route('contact')->with('success', 'Message sent!');
    }
}
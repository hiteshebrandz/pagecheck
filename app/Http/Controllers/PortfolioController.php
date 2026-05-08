<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Blog;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PortfolioController extends Controller
{
    public function index()
    {
        try {
            $blogs = Blog::query()
                ->where('is_published', true)
                ->latest()
                ->get();
        } catch (QueryException $exception) {
            // If migrations are pending (e.g. blogs table missing), keep portfolio page accessible.
            $blogs = new Collection();
        }

        return view('portfolio', compact('blogs'));
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        try {
            Mail::to('hiteshwork0@gmail.com')->send(new ContactFormMail($data));
        } catch (TransportExceptionInterface $exception) {
            return back()
                ->withInput()
                ->withErrors(['mail' => 'Mail server is not configured or reachable. Please check MAIL settings in .env.']);
        }

        return back()->with('contact_success', 'Thank you! Your message has been sent.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use App\Http\Requests\IndexContactRequest;

class AdminController extends Controller
{
    public function index() {
        $categories = Category::all();
        // dd($categories);
        $contacts = Contact::simplePaginate(7);
        $tags = Tag::all();
        // dd($categories);
        return view('admin.index', [
            'categories' => $categories,
            'contacts' => $contacts,
            'tags' => $tags,
        ]);
    }

    public function search(IndexContactRequest $request) {

        if (empty($request->category_id) || empty($request->keyword) ||
            empty($request->gender) || empty($request->date)) {
            return redirect('/admin');
        }

        $contacts = Contact::with('category')
            ->categorySearch($request->category_id)
            ->keywordSearch($request->keyword)
            ->GenderSearch($request->gender)
            ->DateSearch($request->date)
            ->simplePaginate(10);

        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.index', compact('contacts','categories','tags'));

    }

    public function show($contact) {
        $contact = Contact::find($contact);
        return view('admin.show', ['contact' => $contact]);
    }

    public function delete($contact) {
        Contact::find($contact)->delete();
        return redirect('/admin');
    }
}

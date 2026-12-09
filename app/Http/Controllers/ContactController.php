<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Contact;
use App\Models\ContactTag;
use App\Http\Requests\StoreContactRequest;
// use App\Models\Category;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if (!empty($request->query())) {
            $request->flash();
        }

        return view('contact.index', [
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

    public function confirm(StoreContactRequest $request) {
        // dd($request->tag_ids);
        $validated = $request->only([
            'first_name',
            'last_name',
            'gender',
            'email',
            'tel',
            'address',
            'building',
            'category_id',
            'tag_ids',
            'detail',
        ]);
        // dd(Category::ALL());

        // dd($validated);
        $category = Category::find($request->category_id);

        $tags = $request->filled('tag_ids')
        ? Tag::whereIn('id', (array) $request->tag_ids)->get()
        : collect(); // 空のコレクション

        // dd($tags);

        return view('contact.confirm', [
            'validated' => $validated,
            'category' => $category,
            'tags' => $tags,
        ]);
    }

    public function store(Request $request) {
        // dd($request);
        $contact = $request->only([
            'first_name',
            'last_name',
            'gender',
            'email',
            'tel',
            'address',
            'building',
            'category_id',
            'tag_ids',
            'detail',
        ]);

        // dd($contact);
        $createdContact =Contact::create($contact);
        $tagIds = $contact['tag_ids'] ?? [];
        $createdContact->tags()->attach($tagIds);
        // $createdContact->tags()->attach($contact->tag_ids);
        // ContactTag::create($contact);

        return redirect('/thanks');
    }

    public function thanks() {
        // dd('test');
        return view('contact.thanks');
    }

}

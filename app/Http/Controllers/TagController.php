<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;

class TagController extends Controller
{
    public function index() {
        return view('tags.edit');
    }

    public function store(StoreTagRequest $request) {
        // $validated = $request->validate([
        //     'name' => ['required'],
        // ]);
        // dd($validated);
        // dd('store');
        Tag::create($request->validated());
        return redirect('/admin');
    }

    public function destroy($request) {
        // dd($request);
        Tag::find($request)->delete();
        return redirect('/admin');
    }

    public function edit($tag) {
        $tag = Tag::find($tag);
        return view('admin.tags.edit', ['tag' => $tag]);
    }

    public function UpdateTagRequest(StoreTagRequest $request, $tagId) {
        Tag::find($tagId)->update([
            'name' => $request->name,
        ]);
        return redirect('/admin');
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Requests\Api\V1\IndexContactRequest;
use App\Http\Resources\Api\V1\ContactResource;
Use App\Http\Requests\Api\V1\StoreContactRequest;
use App\Http\Requests\Api\V1\UpdateContactRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;


class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexContactRequest $request)
    {
        // $tasks = Contact::all();			//taskテーブルの全レコード

        // return response()->json([
        //     'data' => $tasks			//レスポンスデータ
        // ], 200);						//成功時のレスポンスは200

        // dd($request);
        $validated = $request->validated();
        // dd($validated);

        $query = Contact::query()->with(['category', 'tags']);

        // 部分一致条件：名、姓、email ※カラムの指定条件が空の場合は条件設定から除外
        if (!empty($validated['keyword'])) {
            $keyword = $validated['keyword'];
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // And 性別条件　       ※空の場合は条件設定から除外
        if (!empty($validated['gender'])) {
            $query->where('gender', $validated['gender']);
        }

        // And カテゴリID条件   ※空の場合は条件設定から除外
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // And 作成日フィルタ   ※空の場合は条件設定から除外
        if (!empty($validated['date'])) {
            $query->whereDate('created_at', $validated['date']);
        }

        // 1ページあたりの件数（デフォルト: 20, 最大: 100）
        $perPage = $validated['per_page'] ?? 20;

        $contacts = $query
            ->latest()
            ->paginate($perPage);


        return response()->json([
            'data' => ContactResource::collection($contacts->items()),
            'meta' => [
                'current_page' => $contacts->currentPage(),
                'last_page'    => $contacts->lastPage(),
                'per_page'     => $contacts->perPage(),
                'total'        => $contacts->total(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();
        $tagIds = $validated['tag_ids'] ?? [];
        $contactData = Arr::except($validated, ['tag_ids']);

        $contact = DB::transaction(function () use ($contactData, $tagIds) {
            $contact = Contact::create($contactData);

            if (!empty($tagIds)) {
                $contact->tags()->attach($tagIds);
            }

            return $contact;
        });

        $contact->load(['category', 'tags']);

        return (new ContactResource($contact))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        $contact->load(['category', 'tags']);

        return new ContactResource($contact);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $validated = $request->validated();
        $tagIds = $validated['tag_ids'] ?? [];
        $contactData = Arr::except($validated, ['tag_ids']);

        DB::transaction(function () use ($contact, $contactData, $tagIds) {
            $contact->update($contactData);
            $contact->tags()->sync($tagIds);
        });

        $contact->load(['category', 'tags']);

        return new ContactResource($contact);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json(null, 204);
    }
}

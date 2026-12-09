<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\Tag;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = Contact::factory()->count(20)->create(); //ファクトリーを使用して20件のデータを作成

        $tagIds = Tag::pluck('id'); //戻りはcollection
        foreach ($datas as $data) {
            $pickCount = rand(1, 3); //1から3の間でランダム値を作成
            $randomTagIds = $tagIds->random($pickCount)->all(); //collectionから$pickCountの値の分だけidを取り出し配列にして返す
            $data->tags()->attach($randomTagIds);
            //中間テーブルcontact_tagの
            //contact_idへは$data->id、tag_idへは$randomTagIds
            //の値が設定される
            //$data->id=2の時$randomTagIds=[1,3]ならば中間テーブルcontact_tagへ
            //contact_tag->id=2、contact_tag->tag_id=1
			//contact_tag->id=2、contact_tag->tag_id=3
			//の2レコードがattachにより作成される
        }

    }
}


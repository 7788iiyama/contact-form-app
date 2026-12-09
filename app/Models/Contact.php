<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'category_id',
        'detail',
    ];

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 作成中
    public function scopeKeywordSearch($query, $keyword)
    {
      if (!empty($keyword)) {
        $query->where(function ($q) use ($keyword) {
            $q->where('first_name', 'like', '%' . $keyword . '%')
              ->orWhere('last_name', 'like', '%' . $keyword . '%')
              ->orWhere('email', 'like', '%' . $keyword . '%');
        });
    }
      return $query;
    }

    public function scopeGenderSearch($query, $gender)
    {
      if (!empty($gender)) {
        $query->where('gender', $gender);
      }
      return $query;
    }

    public function scopeCategorySearch($query, $category_id)
    {
      // dd($query);
      if (!empty($category_id)) {
        $query->where('category_id', $category_id);
      }
      return $query;
    }

    public function scopeDateSearch($query, $date)
    {
      // 日付は作成日、更新日のいずれを検索するのが指定がございませんでしたが、
      // 一般的に考えて作成日を検索対象とすると判断
      if (!empty($date)) {
        $dateFrom = $date . ' 00:00:00';
        $dataTo = $date . ' 23:59:59';
        $query->whereBetween('created_at', [$dateFrom, $dataTo]);
      }
      return $query;
    }



}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [ "name","description","price","quantity","category_id","image_url","status","category_id"];

    public function CategoryName(){
        return $this->belongsTo(Category::class,"category_id");
    }

     
    public function getImageUrlAttribute($value){
    return $value ? asset('storage/'.$value) : asset('images/default.png');
}



}

           

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    public $fillable = [
        'title',
        'link',
        'user_id',
        'catagory_id'
    ];
    public function tags(){
        return $this->belongsToMany(Tag::class, 'link_tag');
    }

    public function catagory(){
        return $this->belongsTo(Catagory::class, 'catagory_id');
    }
}

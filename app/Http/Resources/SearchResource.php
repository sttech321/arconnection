<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\Resource;
use App\Http\Requests;
use App\Models\Category;
class SearchResource extends Resource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

       if ($this->category_id == null){
         $catName = 'Generic';
       }else{
         $catName= Category::find($this->category_id)->name;
       }


        return [
          'id' => $this->id,
          'name'=> $this->name,
          'metafilepath' => $this->metafilepath,
          'discription' => $this->discription,
          'armode' => $this->armode,
          'live_target_display' => $this->live_target_display,
          'category_name' => $catName,
        
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DownloadCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data =  parent::toArray($request);
        if(array_key_exists('image', $data) && !is_null($data['image'])){
            $data['image'] = url('storage/'.$data['image']);
        }

        if(array_key_exists('brochures',$data) && count($data['brochures']) > 0){
            $data['brochures'] = collect($data['brochures'])->map(function ($item, $key) {
                if(!is_null($item['image'])){
                    $item['image'] = url('storage/'.$item['image']);
                }

                if(!is_null($item['download_file'])){
                    $item['download_file'] = url('storage/'.$item['download_file']);
                }
                return $item;
            });
        }
        return $data;
    }
}

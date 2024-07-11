<?php

namespace App\Observers;

use App\Models\MainCategory;

class MainCategoryObserver
{
    /**
     * Handle the MainCategory "created" event.
     */
    public function created(MainCategory $mainCategory): void
    {
        //
    }

    /**
     * Handle the MainCategory "updated" event.
     */
    public function updated(MainCategory $mainCategory): void
    {
        //
    }

    /**
     * Handle the MainCategory "deleted" event.
     */
    public function deleted(MainCategory $mainCategory): void
    {
//        removing product
        $products = $mainCategory->products();
        foreach($products as $product){
            $product->productDetails()->delete();
        }

        $mainCategory->products()->delete();

//        removing page



        foreach($mainCategory->children as $child){

            $childonj = MainCategory::find($child->id);

            $child_prods = $childonj->products();
            foreach($child_prods as $product){
                $product->productDetails()->delete();
            }

            $childonj->products()->delete();
            $childonj->pages()->delete();

            $childonj->delete();

        }



        $mainCategory->children()->delete();
        $mainCategory->pages()->delete();

        $mainCategory->practicals()->delete();

        $mainCategory->delete();


    }

    /**
     * Handle the MainCategory "restored" event.
     */
    public function restored(MainCategory $mainCategory): void
    {
        //
    }

    /**
     * Handle the MainCategory "force deleted" event.
     */
    public function forceDeleted(MainCategory $mainCategory): void
    {
        //
    }
}

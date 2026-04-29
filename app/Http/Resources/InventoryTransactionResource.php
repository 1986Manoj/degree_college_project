<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'transaction_date' => $this->created_at, // Transform date format
            'category_name' => $this->category->category_name, // Assuming category relation exists
            'item_name' => $this->itemBySlug() ? ($this->itemBySlug()->item_name . ($this->itemBySlug()->unit ? ' (' . $this->itemBySlug()->unit . ')' : '')) :'', // Concatenate item name and unit
            'quantity' => $this->quantity,
        ];
    }
}

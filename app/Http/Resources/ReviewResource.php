<?php

namespace App\Http\Resources;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = Auth::check() ? Auth::user() : null;
         return [
            'id' => $this->id,
            'rating' => $this->rating,
            'quality' => $this->quality,
            'services' => $this->services,
            'comment' => $this->comment,
            'updated_at' => $this->updated_at->format('d/m/Y H:i'),
            'food_item_id' => $this->food_item_id,
            'customer' => [
                'name' => $this->customer->name ?? $this->user->name ?? 'Khách Vãng Lai',
            ],
            'category_name' => $this->foodItem->category->name ?? 'Không xác định',
            'likes_count' => $this->up_votes ,
            'is_liked' => $this->isLikedBy($user),
        ];                                                                                                          
    }
}

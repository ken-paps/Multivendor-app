<?php

namespace App\Http\Middleware;

use App\Http\Resources\AuthUserResource;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use App\Services\CartService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $cart_service = app(CartService::class);

        $total_qty = $cart_service->getTotalQuantity();
        $total_price = $cart_service->getTotalPrice();
        $cart_items = $cart_service->getCartItems();

        $departments = Department::published()->with('categories')->get();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? new AuthUserResource($request->user()) : null,
            ],
            'success' => [
                'message' => session('success'),
                'time' => microtime(true)
            ],
            'error' => session('error'),
            'total_price' => $total_price,
            'total_qty' => $total_qty,
            'cart_items' => $cart_items,
            'csrf_token' => csrf_token(),
            'departments' => DepartmentResource::collection($departments)->collection->toArray()
        ];
    }
}

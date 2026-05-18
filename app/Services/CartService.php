<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $key = 'cart';

    /**
     * Retrieve all cart items
     *
     * @return array
     */
    public function all(): array
    {
        return Session::get($this->key, []);
    }

    /**
     * Add item to cart
     *
     * @param array $item
     * @param int $quantity
     */
    public function add(array $item, int $quantity = 1): void
    {
        $cart = $this->all();
        $id = $item['id'];

        if (isset($cart[$id])) {
            // Update existing quantity
            $cart[$id]['quantity'] += $quantity;
        } else {
            // Ensure all keys exist
            $cart[$id] = [
                'id'       => $id,
                'title'    => $item['title'] ?? 'Item',
                'name'     => $item['name'] ?? $item['title'] ?? 'Item', // optional for display
                'price'    => $item['price'] ?? 0,
                'image'    => $item['image'] ?? null,
                'type'     => $item['type'] ?? 'all', // product / course / all
                'quantity' => max(1, $quantity),
                'batch_id' => $item['batch_id'] ?? null
            ];
        }

        Session::put($this->key, $cart);
    }

    /**
     * Update cart item quantity
     *
     * @param string $id
     * @param int $quantity
     */
    public function update(string $id, int $quantity): void
    {
        $cart = $this->all();

        if (isset($cart[$id])) {
            if ($quantity <= 0) {
                unset($cart[$id]); // Remove item if quantity <= 0
            } else {
                $cart[$id]['quantity'] = $quantity;
            }

            Session::put($this->key, $cart);
        }
    }

    /**
     * Remove item from cart
     *
     * @param string $id
     */
    public function remove(string $id): void
    {
        $cart = $this->all();

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put($this->key, $cart);
        }
    }

    /**
     * Calculate total price of cart
     *
     * @return float
     */
    public function total(): float
    {
        return collect($this->all())
            ->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1));
    }

    /**
     * Check if cart contains any physical products
     *
     * @return bool
     */
    public function containsPhysical(): bool
    {
        foreach ($this->all() as $item) {
            if (isset($item['type']) && $item['type'] === 'product') {
                return true;
            }
        }
        return false;
    }

    /**
     * Clear the entire cart
     */
    public function clear(): void
    {
        Session::forget($this->key);
    }

    /**
     * Get cart items by type
     *
     * @param string $type
     * @return array
     */
    public function getByType(string $type): array
    {
        return collect($this->all())
            ->filter(fn($item) => ($item['type'] ?? '') === $type)
            ->values()
            ->all();
    }
}

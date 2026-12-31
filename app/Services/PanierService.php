<?php

namespace App\Services;

use Gloudemans\Shoppingcart\Facades\Cart;

class PanierService
{
    /**
     * Retire du panier les produits qui n'existent plus dans la base
     * (supprimés après leur ajout au panier).
     *
     * @return string|null Message pour l'utilisateur, ou null si rien n'a été retiré.
     */
    public static function retirerProduitsIntrouvables(): ?string
    {
        $introuvables = Cart::content()->filter(fn ($item) => ! $item->model);

        if ($introuvables->isEmpty()) {
            return null;
        }

        foreach ($introuvables as $item) {
            Cart::remove($item->rowId);
        }

        return 'Produit(s) supprimé(s), retiré(s) du panier : ' . $introuvables->pluck('name')->implode(', ');
    }
}

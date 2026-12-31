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

    /**
     * Enregistre dans le panier les prix et quantités affichés à l'écran, et
     * reprend le taux de TVA actuel de la fiche de chaque produit.
     *
     * @param array $lignes [rowId => ['qty' => ..., 'price' => ...]]
     */
    public static function actualiser(array $lignes): void
    {
        foreach (Cart::content() as $rowId => $item) {
            // Le taux d'abord : Cart::update() fige le prix TTC avec le taux en cours.
            Cart::setTax($rowId, $item->model->taux_tva ?? 0);
            Cart::update($rowId, [
                'qty' => (float) ($lignes[$rowId]['qty'] ?? $item->qty),
                'price' => (float) ($lignes[$rowId]['price'] ?? $item->price),
            ]);
        }
    }
}

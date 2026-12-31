<?php

namespace App\Http\Controllers;


use App\Jobs\SyncroniseInvoice;
use App\Models\Entreprise;
use App\Models\ObrMouvementStock;
use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\DetailOrder;
use App\Models\RetourProduit;
use Illuminate\Http\Request;
use App\Models\FollowProduct;
use App\Models\PaiementDette;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Http\Controllers\SendInvoiceToOBR;
use App\Models\Compte;
use App\Models\Banque;
use App\Services\PanierService;
use DateTime;
use Str;

class CheckoutController extends Controller
{

    public function store(Request $request)
    {
        $currentData = now()->subDays(env('OBR_RETURN_DAY', 0));

        $validate =
        [
            'client_id' => 'required|exists:clients,id',
            'type_paiement' => 'required',
            'source_canceled_order_id' => 'nullable|exists:orders,id',
            // 'date_facturation' => 'required',
        ];
        $useBanque = filter_var(env('APP_USE_BANQUE', true), FILTER_VALIDATE_BOOLEAN);

        if ($useBanque) {
            $validate['banque_id'] = 'nullable|exists:banques,id';
        }

        if ($request->customer_TIN) {
            // code...
            $validate['customer_TIN'] = 'required|exists:clients';
        }
        $request->validate($validate);
        $sourceCanceledOrder = null;

        if ($request->filled('source_canceled_order_id')) {
            $sourceCanceledOrder = Order::where('is_cancelled', 1)
                ->find($request->source_canceled_order_id);

            if (! $sourceCanceledOrder) {
                Session::flash('error', 'La modification est autorisée seulement pour une facture annulée.');
                return redirect()->route('panier.index');
            }
        }

        // On ne facture pas un panier modifié sans que l'utilisateur le revoie.
        if ($message = PanierService::retirerProduitsIntrouvables()) {
            Session::flash('error', $message . '. Vérifiez le panier avant de valider.');
            return redirect()->route('panier.index');
        }

        if (Cart::count() <= 0) {
            Session::flash('error', 'Votre panier est vide.');
            return redirect()->route('panier.index');
        }
        if ($this->noLongerStock($sourceCanceledOrder)) {
            Session::flash('error', 'Un produit de votre panier ne se trouve plus en stock.');
            return redirect()->route('panier.index');
        }

        $typePaiement = $this->normalizeTypePaiement($request->type_paiement);
        $orderAmount = round((float) Cart::total(0, '.', ''));
        $montantRestant = $orderAmount;

        if ((int) $typePaiement === 3) {
            $request->validate([
                'montant_paye' => 'nullable|numeric|min:0|max:' . $orderAmount,
                'montant_restant' => 'nullable|numeric|min:0|max:' . $orderAmount,
            ]);

            if ($request->filled('montant_paye')) {
                $montantRestant = max(0, $orderAmount - (float) $request->montant_paye);
            } elseif ($request->filled('montant_restant')) {
                $montantRestant = (float) $request->montant_restant;
            }
        }

        // Do this before
        $order = null;
        try {
            DB::beginTransaction();

            if ($sourceCanceledOrder && ! $this->sourceStockWasReturned($sourceCanceledOrder)) {
                $this->restoreCanceledOrderStock($sourceCanceledOrder);
            }

            $this->stockUpdated();
            $client =  Client::find($request->client_id);
            if(!$client) {
                $client =  Client::create([
                    'name' => $request->name,
                    'telephone' => $request->telephone ?? "0000",
                    'description' =>  "",
                    'addresse' => $request->addresse_client ?? "",
                    'customer_TIN' => $request->customer_TIN ?? "",
                    'vat_customer_payer' => $request->vat_customer_payer ? 1 : 0,
                ]);
            }
            // create compte if there doesn't exist

            if(env('APP_USE_ABONEMENT',false)){
                if(!$client->compte){
                    Compte::create([
                        'name' => str_pad($client->id, 4, '0', STR_PAD_LEFT),
                        'montant' => 0,
                        'is_active' => true,
                        'client_id' => $client->id
                    ]);
                }
            }

            $cartInfo = $this->extractCart();
            $nombre_sac = array_sum(array_column($cartInfo, 'nombre_sac'));
            $oder_signuture = "";
            $company = Entreprise::currentEntreprise();
            $banque = null;

            if ($useBanque && $request->filled('banque_id')) {
                $banque = Banque::active()->findOrFail($request->banque_id);
            }
          //  dd($company);
            $tax = Cart::tax();

            if($request->commissionaire_id && $client->commissionnaire_id == null ){
                $client->commissionnaire_id = $request->commissionaire_id;
                //dd( $client->commissionnaire_id);
                $client->save();
            }

            if ($sourceCanceledOrder) {
                Session::put('skip_invoice_generation_delay_once', true);
            }

            $order = Order::create([
                'amount' => $orderAmount,
                'total_quantity' => Cart::count(),
                'total_sacs' => $nombre_sac,
                'tax' => $tax,
                'type_paiement' => $typePaiement,
                'amount_tax' => round(Cart::subtotal()),
                'products'=> serialize($cartInfo),
                'client'=> $client->toJson(),
                'addresse_client'=> $client->addresse,
                'date_facturation'=>  $currentData,
                'invoice_currency' => $request->invoice_currency,
                'type_facture' => 'FACTURE',
                'is_cancelled' => 0,
                'user_id' => Auth::user()->id,
                'client_id' => $request->client_id,
                'commissionaire_id' =>  $client->commissionnaire_id ?? null,
                'banque_id' => $banque->id ?? null,
                'banque' => $banque ? $banque->toJson() : null,
                'company' =>  $company->toJson(),
                'update_info' => $sourceCanceledOrder ? json_encode([
                    'action' => 'MODIFICATION_FACTURE_ANNULEE',
                    'source_order_id' => $sourceCanceledOrder->id,
                    'source_invoice_signature' => $sourceCanceledOrder->invoice_signature,
                    'user_id' => Auth::user()->id,
                    'created_at' => now()->toDateTimeString(),
                ]) : null,
                'created_at' =>  $currentData,
                'updated_at' =>  $currentData,
            ]);

            $signature = SendInvoiceToOBR::getInvoinceSignature($order->id,$order->created_at);
            $order->invoice_signature = $signature;
            foreach ($cartInfo as $key => $item) {
                $product = Product::find($item['id']);
              $d =  ObrMouvementStock::saveMouvement(
                    $product,
                    'SN',
                    $product->price_max, // Prix de reviens
                    $item['quantite'],
                    NULL,
                    $order->id,
                    0,
                    0
                );
               
            }

            $order->save();
            $this->storeTodetailOder($order->id);
            // SEND INVOINCES TO OBR
            if((int) $typePaiement === 3){
                //Enregistre les infos dans les dettes
                PaiementDette::create([
                    'montant' => $orderAmount,
                    'montant_restant' => $montantRestant,
                    'order_id' =>   $order->id ,
                    'status' => $montantRestant <= 0 ? 'DEJA PAYE' : 'NON PAYE'
                ]);
            }
            Cart::destroy();
            Session::forget('editing_canceled_invoice');
            DB::commit();

        } catch (\Exception $e) {
          
            DB::rollBack();
            Session::flash('error', $e->getMessage());
            return back();

        }

        if(isset($order->id)){
            $modelFacture = env('OBR_MODEL_FACTURE', 'MODEL_PROTHEM');
            $currentModelFacture = 'cart.facture_model_default';
            if($modelFacture){
                $currentModelFacture = 'cart.facture_' . Str::lower($modelFacture) ;
                }

            return view($currentModelFacture, compact('order'));
        }

    }

    private function normalizeTypePaiement($typePaiement)
    {
        if ($typePaiement === 'CACHE') {
            return 1;
        }

        if ($typePaiement === 'DETTE') {
            return 3;
        }

        return $typePaiement;
    }

    public function thankyou()
    {
        return Session::has('success') ? view('checkout.thankYou') : redirect()->route('products.index');
    }

    private function noLongerStock(?Order $sourceCanceledOrder = null)
    {
        $sourceProducts = collect($sourceCanceledOrder->products ?? []);
        $canReuseSourceStock = $sourceCanceledOrder && ! $this->sourceStockWasReturned($sourceCanceledOrder);

        foreach (Cart::content() as $item) {
            $product = Product::find($item->model->id);

            if (! $product) {
                return true;
            }

            $availableQuantity = $product->quantite ?? 0;

            if ($canReuseSourceStock) {
                $availableQuantity += $sourceProducts
                    ->where('id', $product->id)
                    ->sum('quantite');
            }

            if ($item->qty > $availableQuantity) {
                return true;
            }
        }
        return false;
    }

    private function sourceStockWasReturned(Order $order)
    {
        return RetourProduit::where('order_id', $order->id)->exists()
            || ObrMouvementStock::where('item_movement_invoice_ref', $order->id)
            ->where('item_movement_type', 'ER')
            ->exists();
    }

    private function restoreCanceledOrderStock(Order $order)
    {
        foreach ($order->products as $productItem) {
            $product = Product::find($productItem['id']);

            if (! $product) {
                continue;
            }

            $quantity = $productItem['quantite'] ?? 0;

            RetourProduit::create([
                'product_id' => $product->id,
                'item_name' => $product->name,
                'order_id' => $order->id,
                'quantite' => $quantity,
                'description' => 'Retour automatique avant modification de la facture annulée #' . $order->id,
                'user_id' => auth()->user()->id ?? 1,
            ]);

            ObrMouvementStock::saveMouvement(
                $product,
                'ER',
                $productItem['price_revient'] ?? 0,
                $quantity,
                'Retour automatique avant modification de la facture annulée #' . $order->id,
                $order->id
            );

            $product->quantite += $quantity;
            $product->save();
        }
    }

    private function stockUpdated()
    {
        $data = [];
        foreach (Cart::content() as $item) {
            $product = Product::find($item->model->id);

            unset($product->created_at);
            unset($product->updated_at);
            unset($product->delete_at);
            $data[] = [
                ... $product->toArray(),
                'quantite' => $product->quantite - $item->qty,
            ];
            //$product->update(['quantite' => $product->quantite - $item->qty]);
        }
        Product::upsert($data, 'id', ['quantite']);
    }

    private function storeTodetailOder($order_id){
        foreach (Cart::content() as $item) {

            DetailOrder::create([

                'product_id' => $item->model->id,
                'quantite' => $item->qty,
                'quantite_stock'=> $item->model->quantite,
                'price_unitaire' => $item->price,
                'code_product' => $item->model->code_product,
                'name' => $item->name,
                'unite_mesure' => $item->model->unite_mesure,
                'date_expiration' => $item->model->date_expiration??new DateTime('today'),
                'order_id' => $order_id,
                'embalage' => $item->embalage

            ]);


            FollowProduct::create([
                'quantite' => $item->qty,
                'details' => $item->model->toJson(),
                'action' => 'VENTE',
                'product_id' => $item->model->id,
            ]);

        }
    }


    private function extractCart(){
        $products = [];
        foreach (Cart::content() as $item) {
            $v = ($item->price * $item->qty) * $item->taxRate /100;
           // $prix_hors_tva =  ($item->price * $item->qty);
            $prix_hors_tva =  ($item->price * $item->qty);
            $interet_unitaire =  ( $item->price - $item->model->price_max );
            $interet_total =  $interet_unitaire * $item->qty;
            $products[] = [
                'id' => $item->id,
                'name' => $item->name,
                'rowId' => $item->rowId,
                'price' => $item->price,
                'unite_mesure' => $item->model->unite_mesure,
                'price_revient' => $item->model->price_max,
                'quantite' => $item->qty,
                'nombre_sac' => ($item->qty / $item->options['embalage'] ?? 1 ),
                'embalage' => $item->options['embalage'],
                'item_ct' => 0,
                'item_tl' => 0 ,
                'item_price_nvat' => $prix_hors_tva,
                'interet_unitaire' => $interet_unitaire,
                'interet_total' => $interet_total,
                'vat' => $v,
                'item_price_wvat' => ($v + $prix_hors_tva),
                'item_total_amount' => ($v + $prix_hors_tva)
            ];
        }

        return $products;
    }

    public function paimenetDette(){

        $dettes = PaiementDette::sortable()->where('status','=','NON PAYE')
        ->orWhere('montant_restant','>',0)
        ->paginate();

        $totalDette = PaiementDette::all()->where('montant_restant','>',0)->sum('montant_restant');


        return view('checkout.paimenet_dette', compact('dettes','totalDette'));
    }
}

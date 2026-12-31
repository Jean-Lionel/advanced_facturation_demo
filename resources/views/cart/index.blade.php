@extends('layouts.app')
@section('content')
@php
    $editingCanceledInvoice = session('editing_canceled_invoice');
    $editingClient = $editingCanceledInvoice['client'] ?? [];
@endphp
<div class="px-4 px-lg-0">
    <!-- For demo purpose -->
    <!-- End -->
    <div class="pb-5">
        <div class="container">

            <div class="row">
                <div class="p-1 mb-1 bg-white rounded shadow-sm col-lg-12">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col" class="border-0 bg-light">
                                        <div class=" text-uppercase">Produit</div>
                                    </th>
                                    <th scope="col" class="border-0 bg-light">
                                        <div class=" text-uppercase">PRIX Revient</div>
                                    </th>
                                    <th scope="col" class="border-0 bg-light">
                                        <div class=" text-uppercase">Qté en Stock</div>
                                    </th>
                                    <th scope="col" class="border-0 bg-light">
                                        <div class="text-uppercase">TVA (%)</div>
                                    </th>

                                    <th scope="col" class="border-0 bg-light">
                                        <div class="text-uppercase">
                                            P.U HTVA
                                        </div>
                                    </th>
                                    <th scope="col" class="border-0 bg-light">
                                        <div class="text-uppercase">
                                            P.U TTC
                                        </div>
                                    </th>

                                    {{--                  <th scope="col" class="border-0 bg-light">--}}
                                        {{--                    <div class="py-2 text-uppercase">CONDITIONEMENT</div>--}}
                                        {{--                  </th>--}}
                                        <th scope="col" class="border-0 bg-light">
                                            <div class="py-2 text-uppercase">QUANTITE</div>
                                        </th>
                                        <th scope="col" class="border-0 bg-light">
                                            <div class="py-2 text-uppercase">P.T HTVA </div>
                                        </th>
                                        <th scope="col" class="border-0 bg-light">
                                            <div class="py-2 text-uppercase">Action</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($paniers as $product)

                                    {{-- expr --}}
                                    <tr>
                                        <th scope="row" class="border-0">
                                            {{$product->name}}
                                        </th>

                                        <th scope="row" class="border-0">
                                            {{getPrice($product->model->price_max)}}
                                        </th>
                                        <th>
                                            {{ $product->model->quantite }}
                                        </th>
                                        <th class="taux_tva">{{ $product->model->taux_tva }}</th>
                                        <th>
                                            <input type="number" class="price_input" data-product="{{ $product->rowId }}"
                                            value="{{ $product->price }}"
                                            data-tva="{{ $product->model->taux_tva }}"
                                            class="form-control"
                                            min="0" value="0" step="any"
                                            >
                                        </th>
                                        <th>
                                            <span id="price_tvac_{{ $product->rowId }}" >{{ $product->model->price_tvac  }}</span>
                                        </th>

                                        {{--                  <td >--}}
                                            {{--                    <input type="text" class="embalage" data-product="{{ $product->rowId }}" style="width:50px;" value="{{$product->options['embalage']}}"/>--}}
                                            {{--                    <b>Kg/Sac</b>--}}
                                            {{--                  </td>--}}

                                            <td class="align-middle border-0">

                                                <input type="number"
                                                value="{{$product->qty}}"
                                                data-id="{{ $product->rowId }}" class="quantite quantite_select" min="1" max="{{$product->model->quantite }}"
                                                step="any"
                                                >

                                            </td>

                                            <th>
                                                <span id="{{ $product->rowId }}">
                                                {{ getPrice($product->subtotal())  }}

                                            </span>
                                            </th>

                                            <td class="align-middle border-0">

                                                <form action="{{ route('cart.destroy',$product->rowId) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" ><i class="fa fa-trash"></i></button>
                                                </form>
                                            </td>

                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <!-- End -->
                        </div>
                    </div>
                    <form action="{{ route('payement') }}" method="post">
                    <div class="p-1 py-2 bg-white rounded shadow-sm row">
                        <div class="col-lg-6">
                            <div class="px-1 py-1 bg-light rounded-pill text-uppercase font-weight-bold">INFORMATION DU CLIENT</div>
                            <div class="p-1">
                                {{$errors}}


                                    {{--  <input type="hidden" name="currentTva" value="{{ $currentTva }}">  --}}
                                    <div class="form-group">
                                        <input type="text" id="chercherClient" name="chercherClient" value="{{ old('chercherClient', $editingClient['name'] ?? '') }}" placeholder="Recherche Ici" class="border-2 form-control form-control-sm">
                                    </div>
                                    <div class="d-flex justify-content-between">

                                        <p>
                                            {{--  <input type="text" name="clientNumber" id="clientNumber" placeholder="
                                            Recherche Ici ">  --}}
                                            {{--  <button onclick="searchClient()" class="btn-sm btn-info">Rechercher</button>  --}}
                                        </p>

                                        <p >
                                            {{--  <input  type="checkbox" style="cursor:pointer" name="vat_customer_payer" id="vat_customer_payer">  --}}
                                            <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm"> Nouveau client </a>
                                        </p>

                                    </div>
                                    <p id="screenError">

                                    </p>
                                    <div>

                                        <input type="hidden" id="date_facturation" value="{{ date('Y-m-d') }}"  name="date_facturation">
                                        <input type="hidden" id="client_id" value="{{ old('client_id', $editingClient['id'] ?? '') }}" name="client_id">
                                    </div>

                                    @csrf
                                    @method('post')
                                    @if ($editingCanceledInvoice)
                                        <input type="hidden" name="source_canceled_order_id" value="{{ $editingCanceledInvoice['order_id'] }}">
                                    @endif
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <input  disabled type="text" id="name" name="name" value="{{ old('name', $editingClient['name'] ?? '') }}" placeholder="Entrer le nom ici" aria-describedby="button-addon3" class="border-2 form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <input  disabled name="telephone" id="telephone" value="{{ old('telephone', $editingClient['telephone'] ?? '') }}" placeholder="Numéro du téléphone" aria-describedby="button-addon3" class="border-2 form-control">
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <input  disabled id="customer_TIN" name="customer_TIN" value="{{ old('customer_TIN', $editingClient['customer_TIN'] ?? '') }}" placeholder="Numéro nif du client" aria-describedby="button-addon3" class="border-2 form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input  disabled id="addresse_client" value="{{ old('addresse_client', $editingClient['addresse'] ?? '') }}" placeholder="Adresse du client" aria-describedby="button-addon3" class="border-2 form-control">
                                            <span id="search_response"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        @php
                                            $useCredit = filter_var(env('APP_USE_CREDIT', false), FILTER_VALIDATE_BOOLEAN);
                                            $cartTotal = Cart::total(0, '.', '');
                                            $oldTypePaiement = old('type_paiement', $editingCanceledInvoice['type_paiement'] ?? null);
                                            $oldMontantPaye = old('montant_paye');
                                            $oldMontantRestant = old('montant_restant');
                                            $useBanque = filter_var(env('APP_USE_BANQUE', true), FILTER_VALIDATE_BOOLEAN);
                                            $oldBanqueId = old('banque_id', $editingCanceledInvoice['banque_id'] ?? null);
                                            $banques = $useBanque ? \App\Models\Banque::active()->orderBy('name')->get() : collect();

                                            if ($oldMontantPaye === null && $oldMontantRestant !== null) {
                                                $oldMontantPaye = max(0, (float) $cartTotal - (float) $oldMontantRestant);
                                            }

                                            $oldMontantPaye = $oldMontantPaye ?? 0;
                                            $montantRestant = max(0, (float) $cartTotal - (float) $oldMontantPaye);
                                        @endphp
                                        <label for="type_paiement">MODE DE PAIEMENT</label>
                                        <select required="" class="form-control" name="type_paiement" id="type_paiement">
                                            <option value="">Choisissez ...</option>
                                            <option value="1" {{ (string) $oldTypePaiement === '1' ? 'selected' : '' }}>en espèce</option>
                                            <option value="2" {{ (string) $oldTypePaiement === '2' ? 'selected' : '' }}>banque</option>
                                            <option value="3" {{ (string) $oldTypePaiement === '3' ? 'selected' : '' }}>à crédit</option>
                                            <option value="4" {{ (string) $oldTypePaiement === '4' ? 'selected' : '' }}>autres</option>
                                        </select>
                                    </div>
                                    @if ($useBanque)
                                        <div class="form-group">
                                            <label for="banque_id">BANQUE</label>
                                            <select class="form-control" name="banque_id" id="banque_id">
                                                <option value="">Choisissez ...</option>
                                                @foreach ($banques as $banque)
                                                    <option value="{{ $banque->id }}" {{ (string) $oldBanqueId === (string) $banque->id ? 'selected' : '' }}>
                                                        {{ $banque->display_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    @if ($useCredit)
                                        <div id="montant_restant_group" style="display: {{ (string) $oldTypePaiement === '3' ? 'block' : 'none' }};">
                                            <div class="form-group">
                                            <label for="montant_paye">MONTANT PAYE</label>
                                            <input type="number"
                                                   min="0"
                                                   max="{{ $cartTotal }}"
                                                   step="0.01"
                                                   name="montant_paye"
                                                   id="montant_paye"
                                                   value="{{ $oldMontantPaye }}"
                                                   class="form-control border-2">
                                            </div>
                                            <input type="hidden"
                                                   name="montant_restant"
                                                   id="montant_restant"
                                                   value="{{ old('montant_restant', $montantRestant) }}">
                                            <p class="text-muted">
                                                MONTANT RESTANT A PAYER :
                                                <b id="montant_restant_text">{{ getPrice($montantRestant) }}</b>
                                            </p>
                                        </div>
                                    @endif
                                    @if (env('APP_USE_ABONEMENT', false))
                                        <div class="form-group">
                                            <input type="hidden" name="commissionaire_id" id="selectedCommisionnaire" value="{{ old('commissionaire_id', $editingCanceledInvoice['commissionaire_id'] ?? '') }}">
                                            <input type="text" class="form-control" id="commissionaire_id" placeholder="PORTEUR" aria-describedby="button-addon3" class="border-2 ">
                                        </div>
                                    @endif

                                    <button type="submit" class="py-2 btn btn-dark rounded-pill btn-block">Valider</button>

                                {{--  <div class="p-2 mb-4 border input-group rounded-pill">
                                    <input type="text" placeholder="Apply coupon" aria-describedby="button-addon3" class="border-0 form-control">
                                    <div class="border-0 input-group-append">
                                        <button id="button-addon3" type="button" class="px-4 btn btn-dark rounded-pill"><i class="mr-2 fa fa-gift"></i>Enregistrer</button>
                                    </div>
                                </div> --}}
                            </div>
                            <div class="px-1 py-1 bg-light rounded-pill text-uppercase font-weight-bold">Instructions pour le client</div>
                        </div>
                        <div class="col-lg-6">
                            <div class="px-1 py-1 bg-light rounded-pill text-uppercase font-weight-bold">Déscription  </div>
                            <div class="p-2">
                                <ul class="mb-2 list-unstyled">
                                    <li class="py-2 d-flex justify-content-between border-bottom"><strong class="text-muted">MONNAIE DE PAIEMENT </strong>
                                        <h5 class="font-weight-bold">
                                           <select name="invoice_currency" id="">
                                            @foreach(TYPE_MONNAIE as $currency)
                                                <option value="{{ $currency }}" {{ old('invoice_currency', $editingCanceledInvoice['invoice_currency'] ?? null) === $currency ? 'selected' : '' }}>{{ $currency }}</option>
                                            @endforeach
                                           </select>
                                           <button type="button" id="actualiser_montants" class="ml-2 btn btn-sm btn-primary" title="Recalculer les montants avec les taux de TVA actuels">
                                               <i class="fas fa-sync-alt"></i> Actualiser
                                           </button>
                                        </h5>
                                    </li>
                                    <li class="py-2 d-flex justify-content-between border-bottom"><strong class="text-muted">PHTVA </strong>
                                        <h5 id="prix_hors_tva" class="font-weight-bold">
                                            <span>{{getPrice(Cart::subtotal())}}</span>
                                        </h5>
                                    </li>
                                    <li class="py-2 d-flex justify-content-between border-bottom"><strong class="text-muted">TVA</strong>
                                        <h5 id="prix_hors_tax" class="font-weight-bold">
                                            {{ getPrice(Cart::tax()) }}
                                        </h5></li>
                                        <li class="py-2 d-flex justify-content-between border-bottom"><strong class="text-muted">Total</strong>
                                            <h5 class="font-weight-bold">
                                                <b id="total_montant">{{ getPrice(Cart::total()) }}</b>
                                            </h5>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>


            </div>
            @stop


            @section('javascript')

            <script>

                const useCredit = @json($useCredit ?? false);
                let cartTotal = @json($cartTotal ?? 0);

                const searchCommissionnaire = async () => {
                    try {
                        const x = await fetch('{{ route('load_commission') }}')
                        .then(res => res.json());
                        return x; // either true or false
                    } catch (err) {
                        return false; // definitely offline
                    }
                };
                const loadingCliens = async () => {
                    try {
                        const x = await fetch('{{ route('getClient','ALL') }}')
                        .then(res => res.json());
                        return x; // either true or false
                    } catch (err) {
                        return false; // definitely offline
                    }
                };


                $(document).ready(async function()  {
                    const typePaiement = $('#type_paiement');
                    const montantRestantGroup = $('#montant_restant_group');
                    const montantPayeInput = $('#montant_paye');
                    const montantRestantInput = $('#montant_restant');
                    const montantRestantText = $('#montant_restant_text');

                    function updateMontantRestant() {
                        let montantPaye = Number(montantPayeInput.val() || 0);

                        if (montantPaye < 0) {
                            montantPaye = 0;
                        }

                        if (montantPaye > cartTotal) {
                            montantPaye = cartTotal;
                        }

                        montantPayeInput.val(montantPaye);
                        const montantRestant = Math.max(0, cartTotal - montantPaye);
                        montantRestantInput.val(montantRestant.toFixed(2));
                        montantRestantText.text(montantRestant.toLocaleString('fr-FR') + ' #FBU');
                    }

                    function toggleMontantRestant() {
                        const isCredit = typePaiement.val() === '3';
                        montantRestantGroup.toggle(useCredit && isCredit);
                        montantPayeInput.prop('required', useCredit && isCredit);
                        montantPayeInput.prop('disabled', !(useCredit && isCredit));
                        montantRestantInput.prop('disabled', !(useCredit && isCredit));

                        if (useCredit && isCredit) {
                            updateMontantRestant();
                        }
                    }

                    typePaiement.on('change', toggleMontantRestant);
                    montantPayeInput.on('input', updateMontantRestant);
                    toggleMontantRestant();

                    var tags = await searchCommissionnaire();
                    var clients = await loadingCliens();

                    const currentTag = tags.map(tag => `${tag.name} |  ${tag.telephone} |${tag.id}`);
                    const currentsClients = clients.map(tag => `${tag.name} |TEL :  ${tag.telephone ?? ""} | NIF: ${tag.customer_TIN ?? ""}  |#${tag.id}`);
                    console.log("TAGS HERE ", currentTag);
                    console.log("tags ", tags);

                    $("#commissionaire_id").autocomplete({
                        source: currentTag,
                        /* focus : showResult,
                        change :showResult,*/
                        select : checkUser
                    });
                    $("#chercherClient").autocomplete({
                        source: currentsClients,
                        /*focus : showResult,
                        change :showResult,*/
                        select : selectClient
                    });

                    function checkUser(event, ui) {
                        let id = ui.item.value.split('|')[2];
                        $("#selectedCommisionnaire").val(id);
                    }
                    function selectClient(event, ui) {
                        //console.log(ui.item.value);
                        const id = ui.item.value.split('|#')[1];
                        const client = clients.filter(client => client.id == id)[0];
                        $("#client_id").val(id)
                        $("#name").val(client.name)
                        $("#telephone").val(client.telephone)
                        $("#addresse_client").val(client.addresse)
                        $("#customer_TIN").val(client.customer_TIN)
                    }

                    function showResult(event, ui) {
                        // $('#cityName').text(ui.item.label)

                    }
                });



                function prixVenteTvac(price, taux = 0.18){
                    return Math.round(price * (1 + taux ));
                }

                let price_input = $('.price_input');
                let quantite_select = $('.quantite_select');
                let embalage = $('.embalage');

                embalage.on('blur', function(){
                    let product_id = this.getAttribute('data-product');
                    let embalage = this.value;
                    var current_tva = $("#current_tva").val();
                    $.ajax(
                    {
                        url : '{{ route('update_emballage') }}',
                        method : 'get',
                        data : {product_id , embalage , current_tva}
                    }

                    ).done(function(data){

                        $("#"+data.rowId).html(data.cart)

                        $("#prix_hors_tva").html(data.prix_hors_tva);
                        $("#total_montant").html(data.total_montant);
                        $("#prix_hors_tax").html(data.prix_hors_tax);
                        console.log(data)
                    })
                    .catch(function(error){
                        console.log(error)
                    })

                });


                price_input.on('keyup', function(){
                    let product_id = this.getAttribute('data-product');
                    let tva = this.getAttribute('data-tva');
                    let price = this.value;
                    var current_tva = $("#current_tva").val();
                    const prix_tva =  prixVenteTvac(this.value , tva);

                    $("#price_tvac_" + product_id).html(prix_tva)
                    $.ajax(
                    {
                        url : '{{ route('update_price') }}',
                        method : 'get',
                        data : {product_id , price,current_tva}
                    }

                    ).done(function(data){

                        $("#"+data.rowId).html(data.cart)

                        $("#prix_hors_tva").html(data.prix_hors_tva);
                        $("#total_montant").html(data.total_montant);
                        $("#prix_hors_tax").html(data.prix_hors_tax);
                        console.log(data)
                    })
                    .catch(function(error){
                        console.log(error)
                    })

                });


                quantite_select.on('keyup',function(){
                    var rowId = this.getAttribute('data-id');
                    var qty = this.value;
                    var current_tva = $("#current_tva").val();

                    $.ajax({
                        url : "{{ asset('update_quantite') }}",
                        method : 'get',
                        data : {
                            rowId, qty, current_tva
                        }

                    }).done(function(data){
                        $("#"+data.rowId).html(data.cart)

                        $("#prix_hors_tva").html(data.prix_hors_tva);
                        $("#total_montant").html(data.total_montant);
                        $("#prix_hors_tax").html(data.prix_hors_tax);

                        console.log(data)
                    }).catch(function(error){
                        console.log(error)
                    })

                })

                $('#actualiser_montants').on('click', function(){
                    const bouton = $(this).prop('disabled', true);
                    const lignes = {};

                    quantite_select.each(function(){
                        lignes[this.dataset.id] = {
                            qty: this.value,
                            price: $(this).closest('tr').find('.price_input').val()
                        };
                    });

                    $.ajax({
                        url : '{{ route('panier.actualiser') }}',
                        method : 'post',
                        dataType : 'json',
                        data : { lignes, _token : '{{ csrf_token() }}' }
                    }).done(function(data){
                        if (data.recharger) {
                            window.location.reload();
                            return;
                        }

                        quantite_select.each(function(){
                            const ligne = data.lignes[this.dataset.id];
                            const tr = $(this).closest('tr');

                            tr.find('.taux_tva').text(ligne.taux_tva);
                            tr.find('.price_input').attr('data-tva', ligne.taux_tva);
                            $("#price_tvac_" + this.dataset.id).text(ligne.prix_ttc);
                            $("#" + this.dataset.id).text(ligne.sous_total);
                        });

                        $("#prix_hors_tva").text(data.prix_hors_tva);
                        $("#prix_hors_tax").text(data.prix_hors_tax);
                        $("#total_montant").text(data.total_montant);

                        cartTotal = data.total;
                        $('#montant_paye').attr('max', cartTotal).trigger('input');
                    }).fail(function(xhr){
                        const erreurs = xhr.status === 422 ? Object.values(xhr.responseJSON.errors).flat() : [];
                        alert(erreurs[0] || "Les montants n'ont pas pu être actualisés. Rechargez la page et réessayez.");
                    }).always(function(){
                        bouton.prop('disabled', false);
                    });
                });

                function searchClient(client){
                    $("#name").val(client.name)
                    $("#telephone").val(client.telephone)
                    $("#addresse_client").val(client.addresse)
                    $("#customer_TIN").val(client.customer_TIN)

                }




            </script>

            @endsection

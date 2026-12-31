{{-- Factures d'une maison pour une période, annulées comprises --}}
@foreach ($factures as $paiement)
    <div class="small text-nowrap">
        <a href="{{ url('orders/' . $paiement->order->id) }}">Facture N° {{ $paiement->order->id }}</a>
        @if ($paiement->order->is_cancelled)
            <span class="badge badge-danger">Annulée</span>
        @endif
    </div>
@endforeach

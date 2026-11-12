<div class="page-footer">
    <div class="company-info-footer">
        @if($order->company->tp_website ?? '')
        <div class="footer-item"><span class="footer-label">Site web</span><span class="footer-value">{{ $order->company->tp_website }}</span></div>
        @endif
        @if($order->company->tp_email ?? '')
        <div class="footer-item"><span class="footer-label">Email</span><span class="footer-value">{{ $order->company->tp_email }}</span></div>
        @endif
        @if($order->company->tp_phone_number ?? '')
        <div class="footer-item"><span class="footer-label">Téléphone</span><span class="footer-value">{!! $order->company->tp_phone_number !!}</span></div>
        @endif
        @if($order->company->tp_bank ?? '')
        <div class="footer-item"><span class="footer-label">Banque</span><span class="footer-value">{{ $order->company->tp_bank }}</span></div>
        @endif
        @if($order->company->tp_account_number ?? '')
        <div class="footer-item"><span class="footer-label">N° de compte</span><span class="footer-value">{{ $order->company->tp_account_number }}</span></div>
        @endif
    </div>
</div>

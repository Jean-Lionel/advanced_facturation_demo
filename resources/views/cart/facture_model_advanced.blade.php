<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $order->type_facture }} - {{ $order->company->tp_name ?? "" }} - {{ $order->id }}</title>
    <style>
        :root {
            --primary-color: #0D69B3;
            --text-color: #4D4D4D;
            --white: #FFFFFF;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            color: var(--text-color);
            position: relative;
            background: var(--white);
        }

        /* A4 Format */
        @page {
            size: A4;
            margin: 5mm;
        }

        .text-center {
            text-align: center;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                width: 100%;
                height: 100%;
                color: var(--text-color) !important;
                background-color: var(--white) !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .container {
                padding: 0 2mm;
                width: 100%;
                min-height: 0;
                height: auto;
                display: block;
                box-shadow: none;
            }

            .diagonal-stripes, .bottom-stripes {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Pied de page répété sur chaque page imprimée */
            /* Le tfoot est répété par le navigateur en bas de chaque page.
               La hauteur fixe pousse le pied de page en bas sur un document d'une page. */
            .print-layout {
                display: table;
                width: 100%;
                height: 284mm;
                margin: 0;
                border-collapse: collapse;
            }

            .print-layout > tbody { display: table-row-group; }
            .print-layout > tfoot { display: table-footer-group; }
            .print-layout > tbody > tr,
            .print-layout > tfoot > tr { display: table-row; }

            .print-layout > tbody > tr > td,
            .print-layout > tfoot > tr > td {
                display: table-cell;
                padding: 0;
                border: none;
                vertical-align: top;
            }

            .print-layout > tfoot > tr > td {
                vertical-align: bottom;
                padding-top: 4mm;
            }

            .screen-footer {
                display: none;
            }

            .table_header {
                background-color: var(--primary-color) !important;
                color: var(--white) !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            table:not(.print-layout) tr, .summary, .payment-info {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }

        /* À l'écran, la mise en page d'impression est transparente */
        @media screen {
            .print-layout,
            .print-layout > tbody,
            .print-layout > tbody > tr,
            .print-layout > tbody > tr > td {
                display: contents;
            }

            .print-layout > tfoot {
                display: none;
            }

            .screen-footer {
                margin-top: auto;
            }
        }

        /* Pied de page : coordonnées de la société */
        .page-footer {
            border-top: 3px solid var(--primary-color);
            background: #eef4fb;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .company-info-footer {
            display: flex;
            justify-content: space-between;
            padding: 6px 4px;
        }

        .footer-item {
            flex: 1 1 auto;
            padding: 0 8px;
            border-left: 1px solid #c9d8ea;
            text-align: center;
        }

        .footer-item:first-child {
            border-left: none;
        }

        .footer-label {
            display: block;
            color: var(--primary-color);
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .footer-value {
            display: block;
            font-size: 11px;
            white-space: nowrap;
        }

        .action-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .btn {
            padding: 10px 20px;
            margin-left: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        .btn-print {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .btn-back {
            background-color: var(--text-color);
            color: var(--white);
        }

        .diagonal-stripes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg,
                var(--primary-color) 0%, var(--primary-color) 25px,
                #e8f0fe 25px, #e8f0fe 50%);
            background-size: 50px 50px;
            z-index: -1;
        }

        .container {
            background: var(--white);
            padding: 2mm;
            min-height: 297mm;
            width: 210mm;
            margin: 0 auto;
            position: relative;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        .header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 0px;
        }

        .logo {
            max-width: 100px;
            max-height: 60px;
            margin-bottom: 6px;
        }
        .company-info h2 {
            color: var(--primary-color);
            margin: 0 0 4px 0;
            font-size: 18px;
        }

        .company-info p {
            margin: 1px 0;
            font-size: 12px;
        }
        .invoice-details {
            text-align: right;
        }
        .invoice-details h1 {
            color: var(--primary-color);
            margin: 0 0 8px 0;
            font-size: 24px;
        }

        .invoice-details p {
            margin: 2px 0;
            font-size: 13px;
        }

        .client-info {
            text-align: right;
            margin-bottom: 10px;
        }

        .client-info h3 {
            color: var(--primary-color);
            margin: 0 0 4px 0;
            font-size: 15px;
        }

        .client-info p {
            margin: 1px 0;
            font-size: 12px;

        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }


        .table_header {
            background-color: var(--primary-color) !important;
            color: var(--white) !important;
            font-weight: normal !important;
        }

        td {
            font-size: 14px;
        }

        /* Montant en lettres à gauche, totaux à droite, juste sous le tableau */
        .summary {
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }

        .amount-in-words {
            flex: 1;
            margin: 0;
            padding: 8px 0;
            font-size: 13px;
        }

        .totals {
            width: 350px;
            flex-shrink: 0;
        }

        .totals table {
            margin-top: 0;
            background: #f8f9fa;
        }

        .totals table td {
            padding: 8px 12px;
        }

        .totals table td:last-child {
            text-align: right;
        }

        .footer {
            font-size: 13px;
            margin-bottom: 10px;
        }

        .payment-info {
            margin-bottom: 10px;
        }

        .payment-info h4 {
            color: var(--primary-color);
            margin: 0 0 10px 0;
        }

        .legal-notice {
            color: var(--text-color);
            font-size: 12px;
            margin-top: 20px;
            padding: 20px 0;
            border-top: 1px solid #ddd;
        }

        .object-title {
            color: var(--primary-color);
            margin: 0 0 20px 0;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="action-buttons no-print">
        <button onclick="window.print()" class="btn btn-print">Imprimer</button>
        <a href="{{ url()->previous() }}" class="btn btn-back">Retour</a>
    </div>

    <div class="diagonal-stripes"></div>
    <div class="container">
        <table class="print-layout">
        <tfoot>
            <tr><td>@include('cart.partials.footer_model_advanced')</td></tr>
        </tfoot>
        <tbody><tr><td>
        <div class="header">
            <div>
                <img src="{{ asset('img/' . env('USE_LOGO_NAME')) }}" alt="Logo" class="logo">
                <div class="company-info">
                    <h2>{{ $order->company?->tp_name ?? "" }}</h2>
                    <p>NIF: {{ $order->company?->tp_TIN ?? "" }}</p>
                    <p>RC: {{ $order->company?->tp_trade_number ?? "" }}</p>
                    <p>{{ $order->company?->tp_address_commune ?? "" }}, {{ $order->company?->tp_address_quartier ?? "" }}</p>
                    <p>{{ $order->company?->tp_address_avenue ?? "" }}</p>
                    <p>Tél: {{ $order->company?->tp_phone_number ?? "" }}</p>
                </div>
            </div>
            <div class="invoice-details">
                <h1>{{ $order->type_facture ?? "FACTURE" }}</h1>
                <p>N°: {{ getInvoiceNumber($order->id) }}</p>
                <p>Date: {{ $order->date_facturation ?? "" }}</p>

                @if(!empty($electronicSignature))
                    <p>ID OBR / Signature électronique: {{ $electronicSignature }}</p>
                @endif
            </div>
        </div>

        <div class="client-info">
            <h3>Client</h3>
            <p>Nom: {{ $order->client?->name ?? '' }}</p>
            <p>Adresse: {{ $order->addresse_client ?? "" }}</p>
            <p>Téléphone: {{ ($order->client?->telephone ?? '') }}</p>
            <p>NIF: {{ ($order->client?->customer_TIN ?? ' --') }}</p>
            @if(($order->client?->email ?? ''))
            <p>Email: {{ ($order->client?->email ?? '') }}</p>
            @endif
        </div>
        <div> Droit à </div>
        <table>
            <thead class="table_header">
                <tr>
                    <th>Description</th>
                    <th>Quantité</th>
                    <th>P.U</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach(($order->products ?? []) as $product)
                <tr>
                    <td>{{ ($product['name'] ?? '') }}</td>
                    <td>{{ ($product['quantite'] ?? 0) }}</td>
                    <td>{{ number_format(($product['price'] ?? 0), 2) }}</td>
                    <td>{{ number_format(($product['item_price_nvat'] ?? 0), 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
        <p class="amount-in-words">Nous disons <strong>{{ getNumberToWord($order->amount ?? 0) }} {{ $order->invoice_currency ?? "" }}</strong></p>
        <div class="totals">
            <table>
                <tr>
                    <td><strong>Montant HT</strong></td>
                    <td>{{ number_format($order->amount_tax ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>TVA</strong></td>
                    <td>{{ number_format($order->tax ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Montant Total TTC</strong></td>
                    <td>{{ number_format($order->amount ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>
        </div>

        <div class="footer">
            <div class="payment-info">
                @if(!empty($order->invoice_signature))
                    <h4><strong>OBR ID:</strong> {{ $order->invoice_signature }}</h4>
                @endif
                @if(!empty($order->commentaire))
                    <div style="margin: 10px 0; padding: 10px; border: 1px dashed #ccc;">
                        <strong>Commentaire :</strong> {{ $order->commentaire }}
                    </div>
                @endif
                <h4 class="text-center payment-info-text">MERCI DE NOUS FAIRE CONFIANCE !!!</h4>
            </div>
            @if(($order->type_facture ?? "") == "PROFORMAT")
            <div>
            <i>Cette facture proforma est valable pour une période de 30 jours à compter de la date d’émission.</i>

            </div>
            @endif
        </div>

        <div class="screen-footer">
            @include('cart.partials.footer_model_advanced')
        </div>
        </td></tr></tbody>
        </table>
    </div>
</body>
</html>

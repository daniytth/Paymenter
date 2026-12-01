<?php

return [
    'services' => 'Tjänster',
    'product' => 'Produkt',
    'price' => 'Pris',
    'status' => 'Status',
    'name' => 'Namn',
    'actions' => 'Åtgärder',
    'view' => 'Visa',

    'product_details' => 'Produktdetaljer',
    'billing_cycle' => 'Faktureringsperiod',
    'cancel' => 'Avbryt',
    'cancellation' => 'Uppsägning Av :service',
    'cancel_are_you_sure' => 'Är du säker på att du vill avbryta den här tjänsten?',
    'cancel_reason' => 'Anledning Till Uppsägning',
    'cancel_type' => 'Uppsägningstyp',
    'cancel_immediate' => 'Avbryt Omedelbart',
    'cancel_end_of_period' => 'Avbryt i Slutet Av Faktureringsperioden',
    'cancel_immediate_warning' => 'När du trycker på knappen nedan kommer tjänsten att avbrytas omedelbart och du kommer inte att kunna använda den längre.',
    'cancellation_requested' => 'Uppsägning begärd',
    'not_cancellable' => 'Denna tjänst kan inte avbrytas',

    'current_plan' => 'Nuvarande Plan',
    'new_plan' => 'Ny Plan',
    'change_plan' => 'Ändra Plan',
    'current_price' => 'Nuvarande Pris',
    'new_price' => 'Nytt Pris',
    'upgrade' => 'Uppgradera',
    'upgrade_summary' => 'Sammanfattning Av Uppgradering',
    'total_today' => 'Totalt idag',
    'upgrade_service' => 'Uppgradera Tjänsten',
    'upgrade_choose_product' => 'Välj En Produkt Att Uppgradera Till',
    'upgrade_choose_config' => 'Välj Konfiguration För Uppgraderingen',
    'next_step' => 'Nästa Steg',

    'upgrade_pending' => 'Du kan inte uppgradera medan det redan finns en öppen uppgraderings- eller nedgraderingsfaktura',

    'outstanding_invoice' => 'Du har en obetald faktura.',
    'view_and_pay' => 'Klicka Här För Att Se Och Betala',

    'statuses' => [
        'pending' => 'Väntande',
        'active' => 'Aktiv',
        'cancelled' => 'Annullerad',
        'suspended' => 'Avstängd',
        'cancellation_pending' => 'Uppsägning Väntar',
    ],
    'billing_cycles' => [
        'day' => 'dag|dagar',
        'week' => 'vecka|veckor',
        'month' => 'månad|månader',
        'year' => 'år|år',
    ],
    'every_period' => 'Varje :period :unit',
    'price_every_period' => ':price per :period :unit',
    'price_one_time' => ':price en gång',
    'renews_in' => 'Förnyas Om',
    'renews_on' => 'Förnyas Den',
    'auto_pay' => 'Automatisk Betalning Med',
    'auto_pay_not_configured' => 'Inte Konfigurerad',

    'no_services' => 'Inga tjänster hittades',
    'update_billing_agreement' => 'Uppdatera Faktureringsavtal',
    'clear_billing_agreement' => 'Rensa Faktureringsavtal',
    'select_billing_agreement' => 'Välj Faktureringsavtal',

    'remove_payment_method' => 'Ta Bort Betalningsmetod',
    'remove_payment_method_confirm' => 'Är du säker på att du vill ta bort betalningsmetoden ":name" från den här tjänsten? Tjänsten kommer inte längre att kunna betala sina fakturor automatiskt.',

    'label' => 'Etikett',
    'label_placeholder' => 'Ange en anpassad etikett för denna tjänst',
    'label_modal_title' => 'Redigera Tjänsteetikett',
    'update_label' => 'Uppdatera Etikett',

    'products' => 'Product(s)',
    'expires_at' => 'Expires',
];
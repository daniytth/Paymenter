<?php

return [
    'services' => 'Usluge',
    'product' => 'Proizvod',
    'price' => 'Cena',
    'status' => 'Status',
    'name' => 'Ime',
    'actions' => 'Akcije',
    'view' => 'Pregled',

    'product_details' => 'Detalji Proizvoda',
    'billing_cycle' => 'Ciklus Naplate',
    'cancel' => 'Otkaži',
    'cancellation' => 'Otkazivanje Usluge :service',
    'cancel_are_you_sure' => 'Da li ste sigurni da želite da otkažete ovu uslugu?',
    'cancel_reason' => 'Razlog Za Otkazivanje',
    'cancel_type' => 'Tip Otkazivanja',
    'cancel_immediate' => 'Odmah Otkaži',
    'cancel_end_of_period' => 'Otkaži Na Kraju Obračunskog Perioda',
    'cancel_immediate_warning' => 'Kada pritisnete dugme ispod, usluga će odmah biti otkazana i više je nećete moći koristiti.',
    'cancellation_requested' => 'Zahtev za otkazivanje je poslat',
    'not_cancellable' => 'Ova usluga ne može biti otkazana',

    'current_plan' => 'Trenutni Paket',
    'new_plan' => 'Novi Paket',
    'change_plan' => 'Promeni Paket',
    'current_price' => 'Trenutna Cena',
    'new_price' => 'Nova Cena',
    'upgrade' => 'Nadogradi',
    'upgrade_summary' => 'Pregled Nadogradnje',
    'total_today' => 'Ukupno Za Danas',
    'upgrade_service' => 'Nadogradi Uslugu',
    'upgrade_choose_product' => 'Izaberite proizvod za nadogradnju',
    'upgrade_choose_config' => 'Izaberite konfiguraciju za nadogradnju',
    'next_step' => 'Sledeći Korak',

    'upgrade_pending' => 'Ne možete izvršiti nadogradnju dok postoji otvorena faktura za nadogradnju ili degradaciju',

    'outstanding_invoice' => 'Imate neplaćenu fakturu.',
    'view_and_pay' => 'Kliknite Ovde Da Pregledate i Platite',

    'statuses' => [
        'pending' => 'Na Čekanju',
        'active' => 'Aktivno',
        'cancelled' => 'Otkazano',
        'suspended' => 'Suspendovano',
        'cancellation_pending' => 'Otkazivanje Na Čekanju',
    ],
    'billing_cycles' => [
        'day' => 'dan|dana',
        'week' => 'nedelja|nedelja',
        'month' => 'mesec|meseci',
        'year' => 'godina|godina',
    ],
    'every_period' => 'Svakih :period :unit',
    'price_every_period' => ':price po :period :unit',
    'price_one_time' => ':price jednokratno',
    'renews_in' => 'Obnavlja Se Za',
    'renews_on' => 'Obnavlja Se Dana',
    'auto_pay' => 'Automatsko Plaćanje Putem',
    'auto_pay_not_configured' => 'Nije Konfigurisano',

    'no_services' => 'Nije pronađena nijedna usluga',
    'update_billing_agreement' => 'Ažuriraj Ugovor o Naplati',
    'clear_billing_agreement' => 'Ukloni Ugovor o Naplati',
    'select_billing_agreement' => 'Izaberi Ugovor o Naplati',

    'remove_payment_method' => 'Ukloni Način Plaćanja',
    'remove_payment_method_confirm' => 'Da li ste sigurni da želite da uklonite način plaćanja ":name" sa ove usluge? Vaša usluga više neće moći da automatski plaća svoje fakture.',

    'label' => 'Oznaka',
    'label_placeholder' => 'Unesite prilagođenu oznaku za ovu uslugu',
    'label_modal_title' => 'Izmeni Oznaku Usluge',
    'update_label' => 'Ažuriraj Oznaku',

    'products' => 'Product(s)',
    'expires_at' => 'Expires',
];
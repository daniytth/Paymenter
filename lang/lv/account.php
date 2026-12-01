<?php

return [
    'account' => 'Konts',
    'personal_details' => 'Personīgā Informācija',
    'security' => 'Drošība',
    'credits' => 'Kredīti',

    'change_password' => 'Mainīt Paroli',


    'passkeys' => 'Piekļuves Atslēgas',
    'passkeys_description' => 'Lai pierakstītos, izmantojiet pirksta nospiedumu, sejas atpazīšanu, drošības atslēgu vai ierīces PIN kodu.',
    'passkeys_unsupported' => 'Šī pārlūkprogramma nevar pievienot piekļuves atslēgas. Jūs joprojām varat pārskatīt un noņemt esošās.',
    'passkey_name' => 'Piekļuves Atslēgas Nosaukums',
    'passkey_name_placeholder' => 'Piemēram, Mans portatīvais dators',
    'add_passkey' => 'Pievienot Piekļuves Atslēgu',
    'no_passkeys' => 'Jūs vēl neesat pievienojis nevienu piekļuves atslēgu.',
    'passkey_added' => 'Pievienots :date',
    'passkey_last_used' => 'Pēdējo Reizi Izmantots :date',
    'remove_passkey' => 'Noņemt',
    'remove_passkey_confirm' => 'Vai noņemt piekļuves atslēgu “:name” no jūsu konta?',
    'remove_passkey_password' => 'Ievadiet savu paroli, lai noņemtu piekļuves atslēgu “:name”.',
    'passkey_confirmation_required' => 'Pirms piekļuves atslēgu pievienošanas vai noņemšanas jums, iespējams, būs jāapstiprina sava parole.',
    'confirm_password' => 'Apstipriniet Paroli',

    'two_factor_authentication' => 'Divfaktoru Autentifikācija',
    'two_factor_authentication_description' => 'Pievienojiet savam kontam papildu drošības slāni, iespējojot divfaktoru autentifikāciju.',
    'two_factor_authentication_enabled' => 'Jūsu kontam ir iespējota divfaktoru autentifikācija.',
    'two_factor_authentication_enable' => 'Iespējot Divfaktoru Autentifikāciju',
    'two_factor_authentication_disable' => 'Atspējot Divfaktoru Autentifikāciju',
    'two_factor_authentication_enable_description' => 'Lai iespējotu divfaktoru autentifikāciju, jums vajag skenēt QR kodu kas norādīts zemāk ar jūsu autentifikatoru piemēram, Google Autentifikators vai Authy lietotni.',
    'two_factor_authentication_qr_code' => 'Noskenējiet zemāk esošo QR kodu ar savu autentifikatora lietotni:',
    'two_factor_authentication_secret' => 'Vai arī ievadiet šo kodu manuāli:',

    'sessions' => 'Sesijas',
    'sessions_description' => 'Pārvaldiet un izlogojiet savas aktīvās sesijas citos pārlūkos un ierīcēs.',
    'logout_sessions' => 'Izlogot Šo Sesiju',

    'input' => [
        'current_password' => 'Pašreizējā Parole',
        'current_password_placeholder' => 'Jūsu pašreizējā parole',
        'new_password' => 'Jaunā Parole',
        'new_password_placeholder' => 'Jūsu jaunā parole',
        'confirm_password' => 'Apstipriniet Paroli',
        'confirm_password_placeholder' => 'Apstipriniet savu jauno paroli',

        'two_factor_code' => 'Ievadiet Kodu No Savas Autentifikatora Lietotnes',
        'two_factor_code_placeholder' => 'Jūsu divfaktoru autentifikācijas kods',

        'currency' => 'Valūta',
        'amount' => 'Summa',
        'amount_placeholder' => 'Amount',
    ],

    'notifications' => [
        'password_changed' => 'Parole ir nomainīta.',
        'password_incorrect' => 'Pašreizējā parole ir nepareiza.',
        'two_factor_enabled' => 'Divfaktoru autentifikācija ir iespējota.',
        'two_factor_disabled' => 'Divfaktoru autentifikācija ir atspējota.',
        'two_factor_code_incorrect' => 'Kods ir nepareizs.',
        'session_logged_out' => 'Sesija ir izlogota.',
    ],

    'no_credit' => 'Jums nav kredītu.',
    'add_credit' => 'Pievienot Kredītu',
    'credit_deposit' => 'Kredīta Iemaksa (:currency)',

    'no_payment_gateways_available' => 'No payment gateways are available.',
    'qr_code_alt' => 'QR code',
    'transaction' => 'Transaction: :id',
    'transaction_id_na' => 'Transaction ID N/A',
    'using' => 'using',
    'impersonating' => 'You are currently impersonating',
];
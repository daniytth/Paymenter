<?php

return [
    'account' => 'Konto',
    'personal_details' => 'Dane Osobowe',
    'security' => 'Bezpieczeństwo',
    'credits' => 'Kredyty',

    'change_password' => 'Zmień Hasło',

    'two_factor_authentication' => 'Uwierzytelnianie Dwuskładnikowe',
    'two_factor_authentication_description' => 'Dodaj dodatkową warstwę zabezpieczeń do swojego konta poprzez włączenie uwierzytelniania dwuskładnikowego.',
    'two_factor_authentication_enabled' => 'Uwierzytelnianie dwuskładnikowe jest włączone dla Twojego konta.',
    'two_factor_authentication_enable' => 'Włącz Uwierzytelnianie Dwuskładnikowe',
    'two_factor_authentication_disable' => 'Wyłącz Uwierzytelnianie Dwuskładnikowe',
    'two_factor_authentication_disable_description' => 'Czy na pewno chcesz wyłączyć uwierzytelnianie dwuskładnikowe? To usunie dodatkową warstwę zabezpieczeń z Twojego konta.',
    'two_factor_authentication_enable_description' => 'Aby włączyć uwierzytelnianie dwuskładnikowe, musisz zeskanować poniższy kod QR za pomocą aplikacji uwierzytelniającej, takiej jak Google Authenticator lub Authy.',
    'two_factor_authentication_qr_code' => 'Zeskanuj poniższy kod QR za pomocą aplikacji uwierzytelniającej:',
    'two_factor_authentication_secret' => 'Lub wprowadź ręcznie następujący kod:',

    'sessions' => 'Sesje',
    'sessions_description' => 'Zarządzaj i wyloguj swoje aktywne sesje na innych przeglądarkach i urządzeniach.',
    'logout_sessions' => 'Wyloguj Tę Sesję',
    'current_device' => 'Bieżące Urządzenie',

    'input' => [
        'current_password' => 'Obecne Hasło',
        'current_password_placeholder' => 'Twoje obecne hasło',
        'new_password' => 'Nowe Hasło',
        'new_password_placeholder' => 'Twoje nowe hasło',
        'confirm_password' => 'Potwierdź Hasło',
        'confirm_password_placeholder' => 'Potwierdź swoje nowe hasło',

        'two_factor_code' => 'Wprowadź kod z aplikacji uwierzytelniającej',
        'two_factor_code_placeholder' => 'Twój kod uwierzytelniania dwuskładnikowego',

        'currency' => 'Waluta',
        'amount' => 'Kwota',
        'payment_gateway' => 'Bramka Płatności',
    ],

    'notifications' => [
        'password_changed' => 'Hasło zostało zmienione.',
        'password_incorrect' => 'Bieżące hasło jest nieprawidłowe.',
        'two_factor_enabled' => 'Uwierzytelnianie dwuskładnikowe zostało włączone.',
        'two_factor_disabled' => 'Uwierzytelnianie dwuskładnikowe zostało wyłączone.',
        'two_factor_code_incorrect' => 'Ten kod jest nieprawidłowy.',
        'session_logged_out' => 'Sesja została wylogowana.',
        'unauthorized' => 'Ta czynność nie jest dozwolona.',
    ],

    'no_credit' => 'Nie masz żadnych kredytów.',
    'add_credit' => 'Dodaj Środki',
    'credit_deposit' => 'Depozyt Kredytowy (:currency)',

    'payment_methods' => 'Metody Płatności',
    'recent_transactions' => 'Ostatnie Transakcje',
    'saved_payment_methods' => 'Zapisane Metody Płatności',
    'setup_payment_method' => 'Skonfiguruj Nową Metodę Płatności',
    'no_saved_payment_methods' => 'Nie posiadasz zapisanych metod płatności.',
    'saved_payment_methods_description' => 'Zarządzaj zapisanymi metodami płatności, aby przyspieszyć płatności i umożliwić płatności automatyczne.',
    'no_saved_payment_methods_description' => 'Możesz dodać metodę płatności, aby przyszłe płatności były szybsze i łatwiejsze oraz włączyć automatyczne płatności dla swoich usług.',
    'add_payment_method' => 'Dodaj Metodę Płatności',
    'payment_method_statuses' => [
        'active' => 'Aktywne',
        'inactive' => 'Nieaktywne',
        'expired' => 'Wygasło',
        'pending' => 'Oczekujące',
    ],
    'payment_method_added' => 'Metoda płatności została dodana.',
    'payment_method_add_failed' => 'Nie udało się dodać metody płatności. Spróbuj ponownie.',
    'services_linked' => 'Połączono Usługi: :count',
    'remove' => 'Usuń',
    'remove_payment_method' => 'Usuń Metodę Płatności',
    'remove_payment_method_confirm' => 'Czy na pewno chcesz usunąć :name? Tej akcji nie można cofnąć.',
    'expires' => 'Wygasa :date',
    'cancel' => 'Anuluj',
    'confirm' => 'Tak, usuń',
    'email_notifications' => 'Powiadomienia E-mail',
    'in_app_notifications' => 'Powiadomienia w Aplikacji',
    'notifications_description' => 'Zarządzaj swoimi preferencjami powiadomień. Możesz wybrać otrzymywanie powiadomień za pomocą poczty e-mail, w aplikacji (push) lub obu.',
    'notification' => 'Powiadomienie',

    'push_notifications' => 'Powiadomienia Push',
    'push_notifications_description' => 'Włącz powiadomienia push, aby otrzymywać aktualizacje w czasie rzeczywistym bezpośrednio w przeglądarce, nawet gdy nie jesteś na stronie.',
    'enable_push_notifications' => 'Włącz Powiadomienia Push',
    'push_status' => [
        'not_supported' => 'Powiadomienia push nie są obsługiwane przez Twoją przeglądarkę.',
        'denied' => 'Powiadomienia push są zablokowane. Włącz je w ustawieniach przeglądarki.',
        'subscribed' => 'Powiadomienia push są włączone.',
    ],
];
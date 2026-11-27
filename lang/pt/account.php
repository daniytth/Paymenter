<?php

return [
    'account' => 'Conta',
    'personal_details' => 'Dados Pessoais',
    'security' => 'Segurança',
    'credits' => 'Créditos',

    'change_password' => 'Alterar Senha',

    'two_factor_authentication' => 'Autenticação De Dois Fatores (2FA)',
    'two_factor_authentication_description' => 'Adicione uma camada extra de segurança à sua conta ativando a autenticação de dois fatores.',
    'two_factor_authentication_enabled' => 'A autenticação de dois fatores está ativada para a sua conta.',
    'two_factor_authentication_enable' => 'Ativar Autenticação De Dois Fatores',
    'two_factor_authentication_disable' => 'Desativar Autenticação De Dois Fatores',
    'two_factor_authentication_disable_description' => 'Tem certeza de que deseja desativar a autenticação de dois fatores? Isso removerá a camada extra de segurança da sua conta.',
    'two_factor_authentication_enable_description' => 'Para ativar a autenticação de dois fatores, você precisa escanear o código QR abaixo com um aplicativo autenticador, como o Google Authenticator ou o Authy.',
    'two_factor_authentication_qr_code' => 'Escaneie o código QR abaixo com o seu aplicativo de autenticação:',
    'two_factor_authentication_secret' => 'Ou insira o seguinte código manualmente:',

    'sessions' => 'Sessões',
    'sessions_description' => 'Gerencie e encerre suas sessões ativas em outros navegadores e dispositivos.',
    'logout_sessions' => 'Encerrar Esta Sessão',
    'current_device' => 'Dispositivo Atual',

    'input' => [
        'current_password' => 'Senha Atual',
        'current_password_placeholder' => 'Sua senha atual',
        'new_password' => 'Nova Senha',
        'new_password_placeholder' => 'Sua nova senha',
        'confirm_password' => 'Confirme a Senha',
        'confirm_password_placeholder' => 'Confirme sua nova senha',

        'two_factor_code' => 'Insira o código do seu aplicativo autenticador',
        'two_factor_code_placeholder' => 'Seu código de autenticação de dois fatores',

        'currency' => 'Moeda',
        'amount' => 'Valor',
        'payment_gateway' => 'Gateway De Pagamento',
    ],

    'notifications' => [
        'password_changed' => 'A senha foi alterada.',
        'password_incorrect' => 'A senha atual está incorreta.',
        'two_factor_enabled' => 'A autenticação de dois fatores foi ativada.',
        'two_factor_disabled' => 'A autenticação de dois fatores foi desativada.',
        'two_factor_code_incorrect' => 'O código está incorreto.',
        'session_logged_out' => 'A sessão foi encerrada.',
        'unauthorized' => 'Esta ação não é permitida.',
    ],

    'no_credit' => 'Você não tem créditos.',
    'add_credit' => 'Adicionar Crédito',
    'credit_deposit' => 'Depósito De Crédito (:currency)',

    'payment_methods' => 'Métodos De Pagamento',
    'recent_transactions' => 'Transações Recentes',
    'saved_payment_methods' => 'Métodos De Pagamento Salvos',
    'setup_payment_method' => 'Configurar Um Novo Método De Pagamento',
    'no_saved_payment_methods' => 'Você não tem métodos de pagamento salvos.',
    'saved_payment_methods_description' => 'Gerencie seus métodos de pagamento salvos para finalizar compras mais rápido e habilitar pagamentos automáticos.',
    'no_saved_payment_methods_description' => 'Você pode adicionar um método de pagamento para tornar pagamentos futuros mais rápidos e fáceis, e habilitar pagamentos automáticos para seus serviços.',
    'add_payment_method' => 'Adicionar Método De Pagamento',
    'payment_method_statuses' => [
        'active' => 'Ativo',
        'inactive' => 'Inativo',
        'expired' => 'Expirado',
        'pending' => 'Pendente',
    ],
    'payment_method_added' => 'O método de pagamento foi adicionado.',
    'payment_method_add_failed' => 'Falha ao adicionar o método de pagamento. Por favor, tente novamente.',
    'services_linked' => ':count serviço(s) vinculado(s)',
    'remove' => 'Remover',
    'remove_payment_method' => 'Remover Método De Pagamento',
    'remove_payment_method_confirm' => 'Tem certeza de que deseja remover :name? Esta ação não pode ser desfeita.',
    'expires' => 'Expira Em :date',
    'cancel' => 'Cancelar',
    'confirm' => 'Sim, remover',
    'email_notifications' => 'Notificações Por E-mail',
    'in_app_notifications' => 'Notificações No Aplicativo',
    'notifications_description' => 'Gerencie suas preferências de notificação. Você pode escolher receber notificações por e-mail, no aplicativo (push) ou ambos.',
    'notification' => 'Notificação',

    'push_notifications' => 'Notificações Push',
    'push_notifications_description' => 'Ative as notificações push para receber atualizações em tempo real diretamente no seu navegador, mesmo quando você não estiver no site.',
    'enable_push_notifications' => 'Ativar Notificações Push',
    'push_status' => [
        'not_supported' => 'As notificações push não são suportadas pelo seu navegador.',
        'denied' => 'As notificações push estão bloqueadas. Por favor, ative-as nas configurações do seu navegador.',
        'subscribed' => 'As notificações push estão ativadas.',
    ],
];
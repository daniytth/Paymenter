<?php

return [
    'account' => '계정',
    'personal_details' => '개인 정보',
    'security' => '보안',
    'credits' => '크레딧',

    'change_password' => '비밀번호 변경',

    'passkeys' => '패스키',
    'passkeys_description' => '지문, 얼굴 인식, 보안 키 또는 기기 PIN을 사용하여 로그인하세요.',
    'passkeys_unsupported' => '이 브라우저는 패스키를 추가할 수 없습니다. 기존 패스키는 계속 검토하고 제거할 수 있습니다.',
    'passkey_name' => '패스키 이름',
    'passkey_name_placeholder' => '예: 내 노트북',
    'add_passkey' => '패스키 추가',
    'no_passkeys' => '아직 패스키를 추가하지 않았습니다.',
    'passkey_added' => ':date에 추가됨',
    'passkey_last_used' => '마지막 사용 :date',
    'remove_passkey' => '제거',
    'remove_passkey_confirm' => '계정에서 패스키 ":name"을(를) 제거하시겠습니까?',
    'remove_passkey_password' => '패스키 ":name"을(를) 제거하려면 비밀번호를 입력하세요.',
    'passkey_confirmation_required' => '패스키를 추가하거나 제거하기 전에 비밀번호를 확인해야 할 수 있습니다.',
    'confirm_password' => '비밀번호 확인',

    'two_factor_authentication' => '2단계 인증',
    'two_factor_authentication_description' => '2단계 인증을 활성화하여 계정에 추가 보안 계층을 더하세요.',
    'two_factor_authentication_enabled' => '계정에 2단계 인증이 활성화되어 있습니다.',
    'two_factor_authentication_enable' => '2단계 인증 활성화',
    'two_factor_authentication_disable' => '2단계 인증 비활성화',
    'two_factor_authentication_enable_description' => '2단계 인증을 활성화하려면 Google Authenticator 또는 Authy와 같은 인증 앱으로 아래 QR 코드를 스캔해야 합니다.',
    'two_factor_authentication_qr_code' => '인증 앱으로 아래 QR 코드를 스캔하세요:',
    'two_factor_authentication_secret' => '또는 다음 코드를 직접 입력하세요:',

    'sessions' => '세션',
    'sessions_description' => '다른 브라우저 및 기기에서 활성화된 세션을 관리하고 로그아웃하세요.',
    'logout_sessions' => '이 세션 로그아웃',

    'input' => [
        'current_password' => '현재 비밀번호',
        'current_password_placeholder' => '현재 비밀번호를 입력하세요',
        'new_password' => '새 비밀번호',
        'new_password_placeholder' => '새 비밀번호를 입력하세요',
        'confirm_password' => '비밀번호 확인',
        'confirm_password_placeholder' => '새 비밀번호를 다시 입력하세요',

        'two_factor_code' => '인증 앱의 코드를 입력하세요',
        'two_factor_code_placeholder' => '2단계 인증 코드',

        'currency' => '통화',
        'amount' => '금액',
        'amount_placeholder' => 'Amount',
    ],

    'notifications' => [
        'password_changed' => '비밀번호가 변경되었습니다.',
        'password_incorrect' => '현재 비밀번호가 올바르지 않습니다.',
        'two_factor_enabled' => '2단계 인증이 활성화되었습니다.',
        'two_factor_disabled' => '2단계 인증이 비활성화되었습니다.',
        'two_factor_code_incorrect' => '코드가 올바르지 않습니다.',
        'session_logged_out' => '세션이 로그아웃되었습니다.',
    ],

    'no_credit' => '크레딧이 없습니다.',
    'add_credit' => '크레딧 추가',
    'credit_deposit' => '크레딧 충전 (:currency)',

    'no_payment_gateways_available' => 'No payment gateways are available.',
    'qr_code_alt' => 'QR code',
    'transaction' => 'Transaction: :id',
    'transaction_id_na' => 'Transaction ID N/A',
    'using' => 'using',
    'impersonating' => 'You are currently impersonating',
];
----------------------------------------------
----------------- 18-08-2024 -----------------
----------------------------------------------
-- For language key add surjopay
INSERT INTO
    Wo_Langs (
        id,
        lang_key,
        type,
        english,
        arabic,
        dutch,
        french,
        german,
        italian,
        portuguese,
        russian,
        spanish,
        turkish,
        hindi,
        chinese,
        urdu,
        indonesian,
        croatian,
        hebrew,
        bengali,
        japanese,
        persian,
        swedish,
        vietnamese,
        danish,
        filipino,
        korean,
        lingala
    )
VALUES (
        NULL,
        'shurjopay',
        '',
        'Shurjo-pay',
        'في الشمس',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Amarpay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay',
        'Shurjo-pay'
    );

--  For config file add surjopay
INSERT INTO
    Wo_Config (id, name, value)
VALUES (
        NULL,
        'shurjopay_payment',
        'no'
    ),
    (
        NULL,
        'shurjopay_mode',
        'sandbox'
    ),
    (
        NULL,
        'shurjopay_username',
        'sp_sandbox'
    ),
    (
        NULL,
        'shurjopay_password',
        'pyyk97hu&6u6'
    ),
    (
        NULL,
        'shurjopay_merchant_prefix',
        'NOK'
    );

--- for node js host
INSERT INTO
    `Wo_Config` (`id`, `name`, `value`)
VALUES (
        NULL,
        'nodejs_client_ssl',
        '0'
    ),
    (
        NULL,
        'nodejs_client_host',
        ''
    ),
    (
        NULL,
        'nodejs_client_port',
        '80'
    );
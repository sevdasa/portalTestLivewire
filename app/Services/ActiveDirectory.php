<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;
use RuntimeException;

class ActiveDirectory
{
    public function authenticate(string $username, string $password): array
    {
        $username = trim($username);

        if ($username === '' || $password === '') {
            $this->invalidCredentials();
        }

        $config = config('active-directory');

        if (
            empty($config['bind_username'])
            || empty($config['bind_password'])
            || ! is_readable($config['ca_file'])
        ) {
            throw new RuntimeException('تنظیمات اتصال AD کامل نیست.');
        }

        ldap_set_option(
            null,
            LDAP_OPT_X_TLS_CACERTFILE,
            $config['ca_file']
        );

        ldap_set_option(
            null,
            LDAP_OPT_X_TLS_REQUIRE_CERT,
            LDAP_OPT_X_TLS_DEMAND
        );

        $ldap = ldap_connect(
            "ldaps://{$config['host']}:{$config['port']}"
        );

        if ($ldap === false) {
            throw new RuntimeException('اتصال به AD برقرار نشد.');
        }

        try {
            ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
            ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);
            ldap_set_option(
                $ldap,
                LDAP_OPT_NETWORK_TIMEOUT,
                $config['timeout']
            );

            $this->bindService($ldap, $config);

            $escaped = ldap_escape(
                $username,
                '',
                LDAP_ESCAPE_FILTER
            );

            $filter = '(&(objectCategory=person)(objectClass=user)'
                . "(|(sAMAccountName={$escaped})(userPrincipalName={$escaped})))";

            $result = @ldap_search(
                $ldap,
                $config['base_dn'],
                $filter,
                $this->attributes(),
                0,
                2,
                $config['timeout']
            );

            if ($result === false) {
                throw new RuntimeException('جست‌وجوی کاربر در AD ناموفق بود.');
            }

            $entries = ldap_get_entries($ldap, $result);

            if ($entries === false || $entries['count'] !== 1) {
                logger()->warning('AD login: account lookup did not return one result', [
                    'count' => $entries === false ? null : $entries['count'],
                ]);

                $this->invalidCredentials();
            }

            $entry = $entries[0];

            if (! @ldap_bind($ldap, $entry['dn'], $password)) {
                $ldapCode = ldap_errno($ldap);
                $diagnostic = '';
                ldap_get_option($ldap, LDAP_OPT_DIAGNOSTIC_MESSAGE, $diagnostic);

                preg_match('/\bdata\s+([0-9a-f]+)\b/i', (string) $diagnostic, $matches);

                logger()->warning('AD login: user bind failed', [
                    'ldap_code' => $ldapCode,
                    'ad_subcode' => $matches[1] ?? null,
                ]);

                $this->invalidCredentials();
            }


            // رمز کارمند فقط برای احراز هویت استفاده می‌شود؛ ذخیره نمی‌شود.
            if (! @ldap_bind($ldap, $entry['dn'], $password)) {
                $this->invalidCredentials();
            }

            // برای خواندن مدیر دوباره از حساب سرویس استفاده می‌کنیم.
            $this->bindService($ldap, $config);

            $user = $this->normalize($entry);
            $managerDn = $entry['manager'][0] ?? null;
            $user['manager'] = null;

            if ($managerDn !== null) {
                $managerResult = @ldap_read(
                    $ldap,
                    $managerDn,
                    '(&(objectCategory=person)(objectClass=user))',
                    $this->attributes()
                );

                if ($managerResult === false) {
                    throw new RuntimeException('خواندن مدیر کاربر از AD ناموفق بود.');
                }

                $managers = ldap_get_entries($ldap, $managerResult);

                if ($managers === false || $managers['count'] !== 1) {
                    throw new RuntimeException('رکورد مدیر در AD معتبر نیست.');
                }

                $user['manager'] = $this->normalize($managers[0]);
            }

            return $user;
        } finally {
            ldap_unbind($ldap);
        }
    }

    private function bindService($ldap, array $config): void
    {
        if (! @ldap_bind(
            $ldap,
            $config['bind_username'],
            $config['bind_password']
        )) {
            throw new RuntimeException('اتصال حساب سرویس به AD ناموفق بود.');
        }
    }

    private function attributes(): array
    {
        return [
            'objectGUID',
            'sAMAccountName',
            'userPrincipalName',
            'displayName',
            'mail',
            'manager',
        ];
    }

    private function normalize(array $entry): array
    {
        $guid = $entry['objectguid'][0] ?? null;

        if ($guid === null) {
            throw new RuntimeException('شناسهٔ ثابت کاربر در AD موجود نیست.');
        }

        return [
            'ad_guid' => bin2hex($guid),
            'ad_dn' => $entry['dn'],
            'username' => $entry['samaccountname'][0] ?? null,
            'upn' => $entry['userprincipalname'][0] ?? null,
            'name' => $entry['displayname'][0]
                ?? $entry['samaccountname'][0],
            'email' => $entry['mail'][0] ?? null,
        ];
    }

    private function invalidCredentials(): never
    {
        throw ValidationException::withMessages([
            'username' => 'نام کاربری یا رمز عبور معتبر نیست.',
        ]);
    }
    public function changePassword(
        string $adGuid,
        string $currentPassword,
        string $newPassword,
    ): void {
        if (strlen($adGuid) !== 32 || ! ctype_xdigit($adGuid)) {
            throw new RuntimeException('شناسه حساب AD معتبر نیست.');
        }

        if ($currentPassword === '' || $newPassword === '') {
            throw new RuntimeException('رمز فعلی و رمز جدید الزامی هستند.');
        }

        $config = config('active-directory');

        if (
            empty($config['bind_username'])
            || empty($config['bind_password'])
            || empty($config['ca_file'])
            || ! is_readable($config['ca_file'])
            || ! ldap_set_option(null, LDAP_OPT_X_TLS_CACERTFILE, $config['ca_file'])
            || ! ldap_set_option(null, LDAP_OPT_X_TLS_REQUIRE_CERT, LDAP_OPT_X_TLS_DEMAND)
        ) {
            throw new RuntimeException('تنظیمات اتصال امن AD معتبر نیست.');
        }

        $ldap = ldap_connect("ldaps://{$config['host']}:{$config['port']}");

        if ($ldap === false) {
            throw new RuntimeException('اتصال به AD برقرار نشد.');
        }

        try {
            ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
            ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);
            ldap_set_option($ldap, LDAP_OPT_NETWORK_TIMEOUT, $config['timeout']);

            $this->bindService($ldap, $config);

            // ad_guid همان خروجی bin2hex در normalize() است.
            $guidFilter = '\\' . implode('\\', str_split($adGuid, 2));

            $result = @ldap_search(
                $ldap,
                $config['base_dn'],
                "(&(objectCategory=person)(objectClass=user)(objectGUID={$guidFilter}))",
                ['objectGUID'],
                0,
                2,
                $config['timeout'],
            );

            $entries = $result === false ? false : ldap_get_entries($ldap, $result);

            if ($entries === false || $entries['count'] !== 1) {
                throw new RuntimeException('حساب کاربر در AD پیدا نشد.');
            }

            $dn = $entries[0]['dn'];

            // حساب سرویس فقط برای جست‌وجو بود؛ تغییر رمز با هویت خود کاربر انجام می‌شود.
            if (! @ldap_bind($ldap, $dn, $currentPassword)) {
                if (ldap_errno($ldap) === 49) {
                    throw ValidationException::withMessages([
                        'current_password' => 'AD احراز هویت را نپذیرفت. رمز فعلی یا وضعیت حساب را بررسی کنید.',
                    ]);
                }

                throw new RuntimeException('احراز هویت در AD انجام نشد.');
            }

            $encode = static fn(string $password): string =>
            mb_convert_encoding('"' . $password . '"', 'UTF-16LE', 'UTF-8');

            $changed = @ldap_modify_batch($ldap, $dn, [
                [
                    'attrib' => 'unicodePwd',
                    'modtype' => LDAP_MODIFY_BATCH_REMOVE,
                    'values' => [$encode($currentPassword)],
                ],
                [
                    'attrib' => 'unicodePwd',
                    'modtype' => LDAP_MODIFY_BATCH_ADD,
                    'values' => [$encode($newPassword)],
                ],
            ]);
            if (! $changed) {
                $ldapCode = ldap_errno($ldap);
                $diagnostic = '';
                ldap_get_option($ldap, LDAP_OPT_DIAGNOSTIC_MESSAGE, $diagnostic);

                preg_match('/^\s*([0-9a-f]{8})\s*:/i', (string) $diagnostic, $match);

                logger()->warning('AD password change: rejected', [
                    'ldap_code' => $ldapCode,
                    'ad_extended_code' => $match[1] ?? null,
                ]);
            }

            if (! $changed) {
                throw ValidationException::withMessages([
                    'password' => 'AD تغییر رمز را نپذیرفت. سیاست رمز سازمان یا مجوز تغییر رمز را بررسی کنید.',
                ]);
            }
        } finally {
            ldap_unbind($ldap);
        }
    }
}

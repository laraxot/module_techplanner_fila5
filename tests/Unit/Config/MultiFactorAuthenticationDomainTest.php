<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Panel;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use Webmozart\Assert\Assert;

/*
 * L'autenticazione a due fattori si sceglie per dominio in `config/local/<dominio>/xra.php`; senza la chiave vale il
 * default di `XotData` (`required`) e ogni utente finisce su `/admin/multi-factor-authentication/set-up` prima di poter
 * lavorare. Il dominio techplanner la vuole facoltativa: ciascuno la attiva dal proprio profilo.
 * Test puro (legge il file di configurazione), nessun DB.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 * @see Modules/User/docs/bmad/stories/0177-enrollment-2fa-amministratore.story.md
 */

const TECHPLANNER_XRA = __DIR__.'/../../../../../config/local/techplanner/xra.php';

function techplannerMfaMode(): MultiFactorAuthenticationModeEnum
{
    /** @var array<string, mixed> $xra */
    $xra = require TECHPLANNER_XRA;
    $raw = $xra['multi_factor_authentication'] ?? '';
    Assert::string($raw);

    return MultiFactorAuthenticationModeEnum::from($raw);
}

test('the techplanner domain declares optional multi factor authentication', function (): void {
    $mode = techplannerMfaMode();

    expect($mode)->toBe(MultiFactorAuthenticationModeEnum::Optional)
        ->and($mode->isEnabled())->toBeTrue()
        ->and($mode->isRequired())->toBeFalse();
})->group('TECHPLANNER-MFA-OPTIONAL-INV-1');

test('with the domain mode the panel offers the authenticator app and never forces the set-up', function (): void {
    $mode = techplannerMfaMode();

    $panel = (new ApplyMultiFactorAuthenticationToPanelAction())->execute(new Panel(), $mode);
    $providers = array_values($panel->getMultiFactorAuthenticationProviders());

    expect($panel->hasMultiFactorAuthentication())->toBeTrue()
        ->and($panel->isMultiFactorAuthenticationRequired())->toBeFalse()
        ->and($providers)->toHaveCount(1)
        ->and($providers[0])->toBeInstanceOf(AppAuthentication::class);
})->group('TECHPLANNER-MFA-OPTIONAL-INV-2');

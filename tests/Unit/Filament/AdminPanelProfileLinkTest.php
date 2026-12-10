<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Panel;
use Modules\TechPlanner\Tests\TestCase;
use Modules\User\Filament\Pages\MyProfilePage;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Con l'autenticazione a due fattori facoltativa si attiva dal profilo (`MyProfilePage`, che ha il form MFA). Se la voce
 * «profilo» del menu utente punta a `#`, la pagina esiste ma nessuno ci arriva: la scelta non e' praticabile.
 * La voce usa una closure perche' al boot del provider le rotte non sono ancora registrate.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */
test('the admin panel profile menu entry points to the page that manages the second factor', function (): void {
    $panel = Filament::getPanel('admin');
    Assert::assertInstanceOf(Panel::class, $panel);

    $profile = $panel->getUserMenuItems()['profile'] ?? null;
    Assert::assertInstanceOf(Action::class, $profile);

    expect($profile->getUrl())->not->toBe('#')
        ->and($profile->getUrl())->toBe(MyProfilePage::getUrl(panel: 'admin'));
})->group('TECHPLANNER-MFA-PROFILE-LINK-INV-1');

<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use Modules\TechPlanner\Models\Appointment;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\ContactMessage;
use Modules\TechPlanner\Models\Control;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Models\DeviceVerification;
use Modules\TechPlanner\Models\Event;
use Modules\TechPlanner\Models\LegalOffice;
use Modules\TechPlanner\Models\LegalRepresentative;
use Modules\TechPlanner\Models\Location;
use Modules\TechPlanner\Models\Machine;
use Modules\TechPlanner\Models\MedicalDirector;
use Modules\TechPlanner\Models\Participant;
use Modules\TechPlanner\Models\PhoneCall;
use Modules\TechPlanner\Models\Policies\ContactMessagePolicy;
use Modules\TechPlanner\Models\Policies\ControlPolicy;
use Modules\TechPlanner\Models\Policies\TechPlannerBasePolicy;
use Modules\TechPlanner\Models\Worker;
use Modules\TechPlanner\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;

uses(TestCase::class);

/*
 * P0-03 esteso (2026-12-27): il test esistente copriva 3 policy su 14 e la
 * discovery Gate su 3 modelli. ControlResource esisteva senza ControlPolicy:
 * in Filament, senza policy, ogni utente del pannello puo' agire (TPL-04).
 * Destinazione: Modules/TechPlanner/tests/Unit/Policies/P0PolicyCoverageTest.php
 * Helper tpUser() gia' definito in TechPlannerPolicyMatrixTest.php: se Pest
 * carica entrambi i file, riusarlo; qui fallback con nome distinto.
 */

/** @param list<string> $roles */
function tpP0User(array $roles): UserContract
{
    /** @var UserContract&Mockery\MockInterface $user */
    $user = Mockery::mock(UserContract::class);
    $user->shouldReceive('hasRole')->andReturnUsing(
        static function (string|array $wanted) use ($roles): bool {
            foreach ((array) $wanted as $role) {
                if (in_array($role, $roles, true)) {
                    return true;
                }
            }

            return false;
        },
    );

    return $user;
}

/** @return list<class-string> */
function tpP0PanelModels(): array
{
    return [
        Appointment::class, Client::class, ContactMessage::class, Control::class,
        Device::class, DeviceVerification::class, Event::class, LegalOffice::class,
        LegalRepresentative::class, Location::class, Machine::class,
        MedicalDirector::class, Participant::class, PhoneCall::class, Worker::class,
    ];
}

it('discovers a TechPlanner policy for every panel model, Control included', function (): void {
    foreach (tpP0PanelModels() as $model) {
        expect(Gate::getPolicyFor($model))->toBeInstanceOf(TechPlannerBasePolicy::class, $model);
    }
    expect(Gate::getPolicyFor(Control::class))->toBeInstanceOf(ControlPolicy::class);
});

it('denies Control to users without a TechPlanner role and delete to operators', function (): void {
    $policy = new ControlPolicy();
    $record = new Control();
    $outsider = tpP0User(['admin']);
    $operator = tpP0User([TechPlannerBasePolicy::ROLE_OPERATOR]);
    $admin = tpP0User([TechPlannerBasePolicy::ROLE_ADMIN]);

    expect($policy->viewAny($outsider))->toBeFalse()
        ->and($policy->create($outsider))->toBeFalse()
        ->and($policy->update($outsider, $record))->toBeFalse()
        ->and($policy->delete($outsider, $record))->toBeFalse()
        ->and($policy->viewAny($operator))->toBeTrue()
        ->and($policy->delete($operator, $record))->toBeFalse()
        ->and($policy->forceDelete($operator, $record))->toBeFalse()
        ->and($policy->delete($admin, $record))->toBeTrue();
});

it('keeps ContactMessage read-and-delete only, even for admins', function (): void {
    $policy = new ContactMessagePolicy();
    $admin = tpP0User([TechPlannerBasePolicy::ROLE_ADMIN]);
    $record = new ContactMessage();

    expect($policy->create($admin))->toBeFalse()
        ->and($policy->update($admin, $record))->toBeFalse()
        ->and($policy->replicate($admin, $record))->toBeFalse()
        ->and($policy->viewAny($admin))->toBeTrue()
        ->and($policy->delete($admin, $record))->toBeTrue();
});

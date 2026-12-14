<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Models;

use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Geo\Models\Traits\GeoTrait;
// --- traits ---
use Modules\TechPlanner\Contracts\WorkerContract;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Override;

/**
 * Modules\TechPlanner\Models\Worker.
 *
 * @property array<array-key, mixed>|null $address
 * @property string $full_address
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int $id
 * @property string|null $type
 * @property int|null $client_id
 * @property string|null $last_name
 * @property string|null $first_name
 * @property string|null $birth_place
 * @property string|null $birth_day
 * @property string|null $date_start
 * @property string|null $date_end
 * @property string|null $note
 * @property string|null $premise
 * @property string|null $premise_short
 * @property string|null $locality
 * @property string|null $locality_short
 * @property string|null $postal_town
 * @property string|null $postal_town_short
 * @property string|null $administrative_area_level_3
 * @property string|null $administrative_area_level_3_short
 * @property string|null $administrative_area_level_2
 * @property string|null $administrative_area_level_2_short
 * @property string|null $administrative_area_level_1
 * @property string|null $administrative_area_level_1_short
 * @property string|null $country
 * @property string|null $country_short
 * @property string|null $street_number
 * @property string|null $street_number_short
 * @property string|null $route
 * @property string|null $route_short
 * @property string|null $postal_code
 * @property string|null $postal_code_short
 * @property string|null $point_of_interest
 * @property string|null $point_of_interest_short
 * @property string|null $political
 * @property string|null $political_short
 * @property string|null $phone
 * @property string|null $website
 * @property string|null $email
 * @property string|null $formatted_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $updated_by
 * @property string|null $created_by
 * @property string $full_name
 * @property string|null $p_iva
 * @property string|null $cod_fisc
 * @property string|null $deleted_at
 * @property string|null $deleted_by
 * @property-read Profile|null $creator
 * @property-read EloquentCollection<int, Device> $devices
 * @property-read int|null $devices_count
 * @property-read Profile|null $updater
 *
<<<<<<< .merge_file_dx3Fgo
 * @method static Builder newModelQuery()
 * @method static Builder newQuery()
 * @method static Builder ofInPolygon(string $polygon_field, float $lat, float $lng)
 * @method static Builder ofJobRoleId(int $id)
 * @method static Builder query()
 * @method static Builder whereAddress($value)
 * @method static Builder whereAdministrativeAreaLevel1($value)
 * @method static Builder whereAdministrativeAreaLevel1Short($value)
 * @method static Builder whereAdministrativeAreaLevel2($value)
 * @method static Builder whereAdministrativeAreaLevel2Short($value)
 * @method static Builder whereAdministrativeAreaLevel3($value)
 * @method static Builder whereAdministrativeAreaLevel3Short($value)
 * @method static Builder whereBirthDay($value)
 * @method static Builder whereBirthPlace($value)
 * @method static Builder whereClientId($value)
 * @method static Builder whereCodFisc($value)
 * @method static Builder whereCountry($value)
 * @method static Builder whereCountryShort($value)
 * @method static Builder whereCreatedAt($value)
 * @method static Builder whereCreatedBy($value)
 * @method static Builder whereDateEnd($value)
 * @method static Builder whereDateStart($value)
 * @method static Builder whereDeletedAt($value)
 * @method static Builder whereDeletedBy($value)
 * @method static Builder whereEmail($value)
 * @method static Builder whereFirstName($value)
 * @method static Builder whereFormattedAddress($value)
 * @method static Builder whereFullAddress($value)
 * @method static Builder whereFullName($value)
 * @method static Builder whereId($value)
 * @method static Builder whereLastName($value)
 * @method static Builder whereLatitude($value)
 * @method static Builder whereLocality($value)
 * @method static Builder whereLocalityShort($value)
 * @method static Builder whereLongitude($value)
 * @method static Builder whereNote($value)
 * @method static Builder wherePIva($value)
 * @method static Builder wherePhone($value)
 * @method static Builder wherePointOfInterest($value)
 * @method static Builder wherePointOfInterestShort($value)
 * @method static Builder wherePolitical($value)
 * @method static Builder wherePoliticalShort($value)
 * @method static Builder wherePostalCode($value)
 * @method static Builder wherePostalCodeShort($value)
 * @method static Builder wherePostalTown($value)
 * @method static Builder wherePostalTownShort($value)
 * @method static Builder wherePremise($value)
 * @method static Builder wherePremiseShort($value)
 * @method static Builder whereRoute($value)
 * @method static Builder whereRouteShort($value)
 * @method static Builder whereStreetNumber($value)
 * @method static Builder whereStreetNumberShort($value)
 * @method static Builder whereType($value)
 * @method static Builder whereUpdatedAt($value)
 * @method static Builder whereUpdatedBy($value)
 * @method static Builder whereWebsite($value)
 * @method static Builder withDistance(float $lat, float $lng)
 * @method static Builder withDistanceCustomField(string $lat_field, string $lng_field, float $lat, float $lng)
=======
 * @method static Builder<static>|Worker newModelQuery()
 * @method static Builder<static>|Worker newQuery()
 * @method static Builder<static>|Worker ofInPolygon(string $polygon_field, float $lat, float $lng)
 * @method static Builder<static>|Worker query()
 * @method static Builder<static>|Worker whereAddress($value)
 * @method static Builder<static>|Worker whereAdministrativeAreaLevel1($value)
 * @method static Builder<static>|Worker whereAdministrativeAreaLevel1Short($value)
 * @method static Builder<static>|Worker whereAdministrativeAreaLevel2($value)
 * @method static Builder<static>|Worker whereAdministrativeAreaLevel2Short($value)
 * @method static Builder<static>|Worker whereAdministrativeAreaLevel3($value)
 * @method static Builder<static>|Worker whereAdministrativeAreaLevel3Short($value)
 * @method static Builder<static>|Worker whereBirthDay($value)
 * @method static Builder<static>|Worker whereBirthPlace($value)
 * @method static Builder<static>|Worker whereClientId($value)
 * @method static Builder<static>|Worker whereCodFisc($value)
 * @method static Builder<static>|Worker whereCountry($value)
 * @method static Builder<static>|Worker whereCountryShort($value)
 * @method static Builder<static>|Worker whereCreatedAt($value)
 * @method static Builder<static>|Worker whereCreatedBy($value)
 * @method static Builder<static>|Worker whereDateEnd($value)
 * @method static Builder<static>|Worker whereDateStart($value)
 * @method static Builder<static>|Worker whereDeletedAt($value)
 * @method static Builder<static>|Worker whereDeletedBy($value)
 * @method static Builder<static>|Worker whereEmail($value)
 * @method static Builder<static>|Worker whereFirstName($value)
 * @method static Builder<static>|Worker whereFormattedAddress($value)
 * @method static Builder<static>|Worker whereFullAddress($value)
 * @method static Builder<static>|Worker whereFullName($value)
 * @method static Builder<static>|Worker whereId($value)
 * @method static Builder<static>|Worker whereLastName($value)
 * @method static Builder<static>|Worker whereLatitude($value)
 * @method static Builder<static>|Worker whereLocality($value)
 * @method static Builder<static>|Worker whereLocalityShort($value)
 * @method static Builder<static>|Worker whereLongitude($value)
 * @method static Builder<static>|Worker whereNote($value)
 * @method static Builder<static>|Worker wherePIva($value)
 * @method static Builder<static>|Worker wherePhone($value)
 * @method static Builder<static>|Worker wherePointOfInterest($value)
 * @method static Builder<static>|Worker wherePointOfInterestShort($value)
 * @method static Builder<static>|Worker wherePolitical($value)
 * @method static Builder<static>|Worker wherePoliticalShort($value)
 * @method static Builder<static>|Worker wherePostalCode($value)
 * @method static Builder<static>|Worker wherePostalCodeShort($value)
 * @method static Builder<static>|Worker wherePostalTown($value)
 * @method static Builder<static>|Worker wherePostalTownShort($value)
 * @method static Builder<static>|Worker wherePremise($value)
 * @method static Builder<static>|Worker wherePremiseShort($value)
 * @method static Builder<static>|Worker whereRoute($value)
 * @method static Builder<static>|Worker whereRouteShort($value)
 * @method static Builder<static>|Worker whereStreetNumber($value)
 * @method static Builder<static>|Worker whereStreetNumberShort($value)
 * @method static Builder<static>|Worker whereType($value)
 * @method static Builder<static>|Worker whereUpdatedAt($value)
 * @method static Builder<static>|Worker whereUpdatedBy($value)
 * @method static Builder<static>|Worker whereWebsite($value)
 * @method static Builder<static>|Worker withDistance(float $lat, float $lng)
 * @method static Builder<static>|Worker withDistanceCustomField(string $lat_field, string $lng_field, float $lat, float $lng)
>>>>>>> .merge_file_MmkCPh
 *
 * @property string|null $googleplace_url
 * @property string|null $googleplace_url_short
 * @property string|null $campground
 * @property string|null $campground_short
 * @property-read Profile|null $deleter
 *
 * @method static Builder whereCampground($value)
 * @method static Builder whereCampgroundShort($value)
 * @method static Builder whereGoogleplaceUrl($value)
 * @method static Builder whereGoogleplaceUrlShort($value)
 *
 * @mixin \Eloquent
 */
class Worker extends BaseModel implements WorkerContract
{
    use GeoTrait;
    use SoftDeletes;

    // protected $connection = 'customer'; // this will use the specified database conneciton

    /** @var list<string> */
    protected $fillable = [
        'id',
        'type',
        'first_name',
        'last_name',
        'full_name',
        'address',
        'full_address',
        'note',
        'birth_day',
        'birth_place',
        'cod_fisc',
        'p_iva',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'address' => 'array',
        ];
    }

    // ---------------- relationships ----------------

    /**
     * Get devices associated with this worker.
     *
     * @return HasMany<Device, $this>
     */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class); // ,customer_id,id
    }

    // ---------------- mutators --------------------------

    public function setBirthDayAttribute(string|Carbon|null $value): void
    {
        try {
            if ($value instanceof Carbon) {
                $this->attributes['birth_day'] = $value;

                return;
            }
            $valueString = SafeStringCastAction::cast($value);
            if ($valueString !== '') {
                $this->attributes['birth_day'] = Carbon::createFromFormat('d/m/Y', $valueString);
            }
        } catch (Exception $e) {
            // Ignore invalid date formats
        }
    }

    public function getFullNameAttribute(string|int|float|bool|null $value): string
    {
        if ($value !== null && $value !== '') {
            return SafeStringCastAction::cast($value);
        }
        $type = $this->getAttribute('type');
        $lastName = $this->getAttribute('last_name');
        $firstName = $this->getAttribute('first_name');

        // Safe string casting for all components
        $typeStr = SafeStringCastAction::cast(is_scalar($type) || $type === null ? $type : '');
        $lastNameStr = SafeStringCastAction::cast(is_scalar($lastName) || $lastName === null ? $lastName : '');
        $firstNameStr = SafeStringCastAction::cast(is_scalar($firstName) || $firstName === null ? $firstName : '');

        $computed = trim($typeStr.' '.$lastNameStr.' '.$firstNameStr);

        return $computed;
    }

    public function getCodFiscAttribute(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = str_replace(' ', '', $value);
        $value = trim($value);
        $nome = substr($value, 0, 3);
        $cognome = substr($value, 3, 3);
        $data = substr($value, 6, 5);
        $citta = substr($value, 11, 4);
        $crc = substr($value, 15, 1);

        return $nome.' '.$cognome.' '.$data.' '.$citta.' '.$crc;
    }
}

<?php
declare(strict_types=1);

namespace App\Models;

use RedSky\Framework\Database\Model;

/**
 * RentalCustomer Model
 *
 * Represents a customer registered in the rental management system.
 */
class RentalCustomer extends Model
{
    protected string $table = 'rental_customers';

    protected string $primaryKey = 'id';

    protected bool $incrementing = true;

    protected string $keyType = 'int';

    protected array $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'personal_id',
        'address',
        'city',
        'country',
    ];
}
<?php

declare(strict_types=1);

namespace Fixture\Project\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * A model that does not live in app/Models — inheritance based counting still
 * finds it, which folder based counting would not.
 */
class Ledger extends Model {}

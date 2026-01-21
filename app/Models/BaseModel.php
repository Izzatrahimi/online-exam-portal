<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    /**
     * Prepare a date for array / JSON serialization.
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format($this->getDateFormat());
    }

    /**
     * Get the format for database stored dates.
     */
    public function getDateFormat()
    {
        return 'Y-m-d H:i:s';
    }

    /**
     * Convert the model instance to an array.
     */
    public function toArray()
    {
        $attributes = parent::toArray();
        
        // Ensure timestamps are in the correct timezone
        foreach ($this->getDates() as $key) {
            if (isset($attributes[$key]) && $attributes[$key] instanceof \DateTimeInterface) {
                $attributes[$key] = $this->serializeDate($attributes[$key]);
            }
        }

        return $attributes;
    }

    /**
     * Return a timestamp as DateTime object with timezone.
     */
    protected function asDateTime($value)
    {
        $dateTime = parent::asDateTime($value);
        
        if ($dateTime instanceof Carbon) {
            return $dateTime->setTimezone(config('app.timezone'));
        }

        return $dateTime;
    }
}

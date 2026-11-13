<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Capital extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'country', 'country_code', 'population',
        'description', 'founded_at', 'image',
    ];

    protected $casts = [
        'founded_at' => 'date',
        'population' => 'float',
    ];

    // Мутаторы: преобразуют значение при записи в БД
    protected function name(): Attribute
    {
        return Attribute::make(set: fn ($v) => trim($v));
    }

    protected function countryCode(): Attribute
    {
        return Attribute::make(set: fn ($v) => mb_strtoupper(trim($v)));
    }

    protected function foundedAt(): Attribute
    {
        return Attribute::make(
            set: fn ($v) => $v ? Carbon::parse($v)->format('Y-m-d') : null,
        );
    }

    // Аксессоры: преобразуют значение при выводе
    protected function populationFormatted(): Attribute
    {
        return Attribute::make(get: function () {
            $n = rtrim(rtrim(number_format($this->population, 1, ',', ''), '0'), ',');
            return "$n млн чел.";
        });
    }

    protected function foundedAtFormatted(): Attribute
    {
        return Attribute::make(get: fn () => $this->founded_at?->format('d.m.Y'));
    }
}
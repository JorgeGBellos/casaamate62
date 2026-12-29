<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'data',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    public static function current(): self
    {
        $record = static::query()->first();

        if ($record) {
            return $record;
        }

        return static::query()->create([
            'data' => static::defaults(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'phone' => '+52 (999) 649 1257',
            'phone_href' => 'tel:+529996491257',
            'whatsapp' => '529996491257',
            'email' => 'hola@casaamate62.com',
            'address' => 'Calle 62 # 42 x 49 y 51 Centro Mérida Yucatán MX 92103',
            'hours' => [
                'es' => 'Recepción: 7am - 11pm',
                'en' => 'Reception: 7am - 11pm',
            ],
            'instagram' => 'https://www.instagram.com/casaamate62',
            'facebook' => '',
            'maps_url' => 'https://maps.app.goo.gl/jxbcjCd3YXRxaYe58',
            'maps_embed' => '',
            'street' => 'Calle 62 #42',
            'locality' => 'Mérida',
            'region' => 'Yucatán',
            'postal' => '97000',
            'country' => 'MX',
            'latitude' => '20.967370',
            'longitude' => '-89.623703',
        ];
    }
}

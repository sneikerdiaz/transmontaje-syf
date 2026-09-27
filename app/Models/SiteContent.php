<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $fillable = [
        'mission',
        'vision',
        'logo_path',
        'contact_email',
        'contact_phone',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'youtube_url',
    ];

    public static function defaults(): array
    {
        return [
            'mission' => 'Gestionar y administrar activos inmobiliarios con profesionalidad, transparencia y eficiencia, ofreciendo soluciones de alquiler que aporten seguridad, confianza y valor a nuestros clientes.\n\nEn GESTION DE ACTIVOS SYF SL trabajamos para optimizar el rendimiento de nuestro patrimonio inmobiliario mediante una gestion responsable, un servicio cercano y el cumplimiento de la normativa vigente.',
            'vision' => 'Ser una empresa de referencia en la gestion y explotacion de activos inmobiliarios en Espana, reconocida por la calidad de sus inmuebles, la excelencia en la gestion, la innovacion en los procesos y la generacion de valor sostenible para clientes, colaboradores e inversores.',
            'logo_path' => '',
            'contact_email' => '',
            'contact_phone' => '',
            'facebook_url' => '',
            'twitter_url' => '',
            'instagram_url' => '',
            'youtube_url' => '',
        ];
    }
}

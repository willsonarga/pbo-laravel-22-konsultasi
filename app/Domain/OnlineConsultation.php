<?php

namespace App\Domain;

use InvalidArgumentException;

class OnlineConsultation extends Consultation
{
    private string $platform;

    public function __construct(
        string $patientName,
        string $doctorName,
        string $platform
    ) {
        parent::__construct($patientName, $doctorName);

        $platform = trim($platform);

        if ($platform === '') {
            throw new InvalidArgumentException(
                'Platform konsultasi wajib diisi.'
            );
        }

        $this->platform = $platform;
    }

    public function getType(): string
    {
        return 'online';
    }

    public function getDescription(): string
    {
        return 'Konsultasi online melalui ' . $this->platform;
    }

    public function getPlatform(): string
    {
        return $this->platform;
    }
}

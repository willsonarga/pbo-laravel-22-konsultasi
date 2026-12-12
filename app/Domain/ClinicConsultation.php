<?php

namespace App\Domain;

use InvalidArgumentException;

class ClinicConsultation extends Consultation
{
    private string $clinicAddress;

    public function __construct(
        string $patientName,
        string $doctorName,
        string $clinicAddress
    ) {
        parent::__construct($patientName, $doctorName);

        $clinicAddress = trim($clinicAddress);

        if ($clinicAddress === '') {
            throw new InvalidArgumentException(
                'Alamat klinik wajib diisi.'
            );
        }

        $this->clinicAddress = $clinicAddress;
    }

    public function getType(): string
    {
        return 'clinic';
    }

    public function getDescription(): string
    {
        return 'Konsultasi langsung di ' . $this->clinicAddress;
    }

    public function getClinicAddress(): string
    {
        return $this->clinicAddress;
    }
}

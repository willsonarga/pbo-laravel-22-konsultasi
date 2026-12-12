<?php

namespace App\Domain;

use InvalidArgumentException;

abstract class Consultation
{
    // Encapsulation: property dilindungi menggunakan private
    private string $patientName;
    private string $doctorName;

    // Constructor
    public function __construct(
        string $patientName,
        string $doctorName
    ) {
        $patientName = trim($patientName);
        $doctorName = trim($doctorName);

        if ($patientName === '' || $doctorName === '') {
            throw new InvalidArgumentException(
                'Nama pasien dan dokter wajib diisi.'
            );
        }

        $this->patientName = $patientName;
        $this->doctorName = $doctorName;
    }

    // Getter
    public function getPatientName(): string
    {
        return $this->patientName;
    }

    public function getDoctorName(): string
    {
        return $this->doctorName;
    }

    // Kontrak yang harus diterapkan child class
    abstract public function getType(): string;

    abstract public function getDescription(): string;

    // Method biasa
    public function getSummary(): string
    {
        return 'Pasien ' . $this->patientName
            . ' berkonsultasi dengan Dr. '
            . $this->doctorName
            . ' melalui '
            . $this->getDescription();
    }
}

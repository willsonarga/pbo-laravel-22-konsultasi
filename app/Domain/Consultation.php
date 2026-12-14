<?php

namespace App\Domain;

use InvalidArgumentException;

abstract class Consultation
{
    // Private: hanya dapat diakses dari kelas ini.
    private string $patientName;

    // Protected: dapat diakses dari kelas turunan.
    protected string $doctorName;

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

    // Getter untuk property private.
    public function getPatientName(): string
    {
        return $this->patientName;
    }

    // Setter dengan validasi.
    public function setPatientName(string $patientName): void
    {
        $patientName = trim($patientName);

        if ($patientName === '') {
            throw new InvalidArgumentException(
                'Nama pasien tidak boleh kosong.'
            );
        }

        $this->patientName = $patientName;
    }

    // Getter untuk property protected.
    public function getDoctorName(): string
    {
        return $this->doctorName;
    }

    // Setter dengan validasi.
    public function setDoctorName(string $doctorName): void
    {
        $doctorName = trim($doctorName);

        if ($doctorName === '') {
            throw new InvalidArgumentException(
                'Nama dokter tidak boleh kosong.'
            );
        }

        $this->doctorName = $doctorName;
    }

    // Kontrak untuk kelas turunan.
    abstract public function getType(): string;

    abstract public function getDescription(): string;

    // Method umum.
    public function getSummary(): string
    {
        return 'Pasien ' . $this->patientName
            . ' berkonsultasi dengan Dr. '
            . $this->doctorName
            . ' melalui '
            . $this->getDescription();
    }
}

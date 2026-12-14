<?php

namespace Tests\Unit;

use App\Domain\AppointmentData;
use App\Domain\BookingCodeGenerator;
use App\Domain\ClinicConsultation;
use App\Domain\Consultation;
use App\Domain\OnlineConsultation;
use App\Exceptions\ScheduleAlreadyBookedException;
use App\Interfaces\ScheduleInterface;
use App\Services\ScheduleService;
use App\Traits\FormatsBookingCode;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class DomainPboTest extends TestCase
{
    public function test_appointment_data_stores_valid_information(): void
    {
        $data = new AppointmentData(
            1,
            10,
            '  Konsultasi simulasi  '
        );

        $this->assertSame(1, $data->getPatientId());
        $this->assertSame(10, $data->getScheduleId());
        $this->assertSame(
            'Konsultasi simulasi',
            $data->getComplaint()
        );
    }

    public function test_appointment_data_rejects_invalid_ids(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new AppointmentData(0, 10, 'Keluhan simulasi');
    }

    public function test_appointment_data_converts_empty_complaint_to_null(): void
    {
        $data = new AppointmentData(1, 10, '   ');

        $this->assertNull($data->getComplaint());
    }

    public function test_online_and_clinic_consultations_use_polymorphism(): void
    {
        $consultations = [
            new OnlineConsultation(
                'Andi',
                'Budi',
                'Platform Simulasi'
            ),

            new ClinicConsultation(
                'Sinta',
                'Rudi',
                'Klinik Simulasi'
            ),
        ];

        foreach ($consultations as $consultation) {
            $this->assertInstanceOf(
                Consultation::class,
                $consultation
            );

            $this->assertNotEmpty(
                $consultation->getType()
            );

            $this->assertNotEmpty(
                $consultation->getDescription()
            );

            $this->assertNotEmpty(
                $consultation->getSummary()
            );
        }

        $this->assertSame(
            'online',
            $consultations[0]->getType()
        );

        $this->assertSame(
            'clinic',
            $consultations[1]->getType()
        );

        $this->assertSame(
            'Platform Simulasi',
            $consultations[0]->getPlatform()
        );

        $this->assertSame(
            'Klinik Simulasi',
            $consultations[1]->getClinicAddress()
        );
    }

    public function test_consultation_rejects_empty_patient_name(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new OnlineConsultation(
            '   ',
            'Budi',
            'Platform Simulasi'
        );
    }

    public function test_booking_code_generator_returns_valid_format(): void
    {
        $code = BookingCodeGenerator::generate();

        $this->assertMatchesRegularExpression(
            '/^\d{8}-[A-F0-9]{8}$/',
            $code
        );
    }

    public function test_booking_code_trait_formats_code_correctly(): void
    {
        $formatter = new class {
            use FormatsBookingCode;
        };

        $result = $formatter->formatBookingCode('  abc123  ');

        $this->assertSame('KNS-ABC123', $result);
    }

    public function test_schedule_service_implements_schedule_interface(): void
    {
        $service = new ScheduleService();

        $this->assertInstanceOf(
            ScheduleInterface::class,
            $service
        );
    }

    public function test_custom_exception_extends_runtime_exception(): void
    {
        $exception = new ScheduleAlreadyBookedException(
            'Jadwal tidak tersedia.'
        );

        $this->assertInstanceOf(
            RuntimeException::class,
            $exception
        );

        $this->assertSame(
            'Jadwal tidak tersedia.',
            $exception->getMessage()
        );
    }


    public function test_consultation_uses_private_and_protected_properties_with_getters_and_setters(): void
    {
        $consultation = new OnlineConsultation(
            'Andi Saputra',
            'Budi Santoso',
            'Platform Simulasi'
        );

        // Mengubah nilai melalui setter.
        $consultation->setPatientName('Sinta');
        $consultation->setDoctorName('Rudi');

        // Memeriksa nilai melalui getter.
        $this->assertSame(
            'Sinta',
            $consultation->getPatientName()
        );

        $this->assertSame(
            'Rudi',
            $consultation->getDoctorName()
        );

        // Memeriksa modifier property.
        $patientProperty = new \ReflectionProperty(
            Consultation::class,
            'patientName'
        );

        $doctorProperty = new \ReflectionProperty(
            Consultation::class,
            'doctorName'
        );

        $this->assertTrue($patientProperty->isPrivate());
        $this->assertTrue($doctorProperty->isProtected());
    }
}

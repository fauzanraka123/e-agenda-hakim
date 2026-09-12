<?php

namespace Tests\Unit;

use App\Models\Perkara;
use App\Services\ForwardChainingService;
use PHPUnit\Framework\TestCase;

class ForwardChainingServiceTest extends TestCase
{
    public function test_determine_urgency_returns_high_for_high_priority_conditions(): void
    {
        $service = new ForwardChainingService();

        $perkara = new Perkara();
        $perkara->lama_perkara = 400;
        $perkara->jumlah_pihak = 8;
        $perkara->jenis_perkara = 'Perceraian';

        $this->assertSame('tinggi', $service->determineUrgency($perkara));
    }

    public function test_determine_urgency_returns_medium_for_medium_priority_conditions(): void
    {
        $service = new ForwardChainingService();

        $perkara = new Perkara();
        $perkara->lama_perkara = 200;
        $perkara->jumlah_pihak = 2;
        $perkara->jenis_perkara = 'Sengketa Tanah';

        $this->assertSame('sedang', $service->determineUrgency($perkara));
    }

    public function test_determine_urgency_returns_low_when_no_rule_matches(): void
    {
        $service = new ForwardChainingService();

        $perkara = new Perkara();
        $perkara->lama_perkara = 90;
        $perkara->jumlah_pihak = 2;
        $perkara->jenis_perkara = 'Sengketa Tanah';

        $this->assertSame('rendah', $service->determineUrgency($perkara));
    }

    public function test_determine_urgency_uses_high_priority_over_medium(): void
    {
        $service = new ForwardChainingService();

        $perkara = new Perkara();
        $perkara->lama_perkara = 250;
        $perkara->jumlah_pihak = 4;
        $perkara->jenis_perkara = 'Hak Asuh Anak';

        $this->assertSame('tinggi', $service->determineUrgency($perkara));
    }

    public function test_determine_urgency_returns_high_for_six_parties(): void
    {
        $perkara = new Perkara([
            'lama_perkara' => 30,
            'jumlah_pihak' => 6,
            'jenis_perkara' => 'Waris',
        ]);

        $this->assertSame('tinggi', (new ForwardChainingService())->determineUrgency($perkara));
    }

    public function test_determine_urgency_returns_medium_for_perceraian(): void
    {
        $perkara = new Perkara([
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
            'jenis_perkara' => 'Perceraian',
        ]);

        $this->assertSame('sedang', (new ForwardChainingService())->determineUrgency($perkara));
    }

    public function test_determine_urgency_returns_medium_for_four_parties(): void
    {
        $perkara = new Perkara([
            'lama_perkara' => 30,
            'jumlah_pihak' => 4,
            'jenis_perkara' => 'Waris',
        ]);

        $this->assertSame('sedang', (new ForwardChainingService())->determineUrgency($perkara));
    }

    public function test_cerai_gugat_uses_same_classification_as_perceraian(): void
    {
        $perkara = new Perkara([
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
            'jenis_perkara' => 'Cerai Gugat',
        ]);

        $this->assertSame('sedang', (new ForwardChainingService())->determineUrgency($perkara));
    }
}

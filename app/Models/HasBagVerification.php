<?php

namespace App\Models;

trait HasBagVerification
{
    public function getBagVerificationStats(): array
    {
        $shiftsData = $this->bag_weights ?? $this->bags_data;
        if (is_string($shiftsData)) {
            $shiftsData = json_decode($shiftsData, true);
        }

        if (!$shiftsData || !is_array($shiftsData)) {
            return ['verified' => 0, 'total' => 0];
        }

        $totalBags = 0;
        $verifiedBags = 0;

        $isLegacy = count($shiftsData) > 0 && !isset($shiftsData[0]['shift_code']);

        if ($isLegacy) {
            foreach ($shiftsData as $bag) {
                if (isset($bag['bag_no']) || isset($bag['weight'])) {
                    $totalBags++;
                    $isVerified = (isset($bag['is_verified']) && $bag['is_verified']) || (isset($bag['status']) && strtolower($bag['status']) === 'verified');
                    if ($isVerified) {
                        $verifiedBags++;
                    }
                }
            }
        } else {
            foreach ($shiftsData as $shift) {
                if (isset($shift['bags']) && is_array($shift['bags'])) {
                    foreach ($shift['bags'] as $bag) {
                        $totalBags++;
                        $isVerified = (isset($bag['is_verified']) && $bag['is_verified']) || (isset($bag['status']) && strtolower($bag['status']) === 'verified');
                        if ($isVerified) {
                            $verifiedBags++;
                        }
                    }
                }
            }
        }

        return [
            'verified' => $verifiedBags,
            'total' => $totalBags
        ];
    }

    public function allBagsVerified(): bool
    {
        $stats = $this->getBagVerificationStats();
        return $stats['total'] > 0 && $stats['verified'] === $stats['total'];
    }

    public function labReportAvailable(): bool
    {
        if (isset($this->lot_no)) {
            return QcRawMaterialTest::where('lot_no', $this->lot_no)->exists();
        }
        return false;
    }
}
